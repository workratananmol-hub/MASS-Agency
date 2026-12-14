<?php
/*
 * MASS contact form endpoint.
 *
 * Receives the contact form as JSON, checks it, appends it to the
 * "MASS Website Leads" Google Sheet through a Google Apps Script web app, and
 * emails a copy to info@mass.llc. Answers {"ok":true} when the lead was saved
 * in at least one of those places; otherwise the page falls back to the
 * prepared email.
 *
 * Secrets are NOT in this repository. They live in mass-lead-config.php, one
 * level above public_html (see integrations/LEADS_SETUP.md).
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
}

// Accept requests from the site itself only.
$allowedHosts = ['mass.llc', 'www.mass.llc'];
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$originHost = strtolower((string) parse_url($origin, PHP_URL_HOST));
if ($originHost === '' || !in_array($originHost, $allowedHosts, true)) {
    respond(403, ['ok' => false, 'error' => 'forbidden']);
}

$configFile = dirname(__DIR__, 2) . '/mass-lead-config.php';
$config = is_file($configFile) ? require $configFile : [];
if (!is_array($config)) {
    $config = [];
}
$sheetUrl = (string) ($config['sheet_webhook_url'] ?? '');
$sheetSecret = (string) ($config['sheet_secret'] ?? '');
$notifyEmail = (string) ($config['notify_email'] ?? 'info@mass.llc');
$fromEmail = (string) ($config['from_email'] ?? 'info@mass.llc');

$raw = file_get_contents('php://input', false, null, 0, 20000);
$input = json_decode($raw === false ? '' : $raw, true);
if (!is_array($input)) {
    respond(400, ['ok' => false, 'error' => 'bad_request']);
}

// Honeypot: real visitors never fill this hidden field.
if (trim((string) ($input['website'] ?? '')) !== '') {
    respond(200, ['ok' => true]);
}

function field(array $input, string $key, int $max): string
{
    $value = (string) ($input[$key] ?? '');
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = trim($value);
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}

$lead = [
    'name' => field($input, 'name', 120),
    'email' => field($input, 'email', 254),
    'company' => field($input, 'company', 160),
    'budget' => field($input, 'budget', 40),
    'found_us' => field($input, 'found_us', 80),
    'message' => field($input, 'message', 5000),
    'page' => field($input, 'page', 200),
    'referrer' => field($input, 'referrer', 300),
    'utm_source' => field($input, 'utm_source', 100),
    'utm_medium' => field($input, 'utm_medium', 100),
    'utm_campaign' => field($input, 'utm_campaign', 100),
    'country' => strtoupper(field($_SERVER, 'HTTP_CF_IPCOUNTRY', 2)),
];

$budgets = ['', 'Under $15,000', '$15,000–$50,000', '$50,000–$100,000', '$100,000+'];
if ($lead['name'] === '' || $lead['message'] === '' || !filter_var($lead['email'], FILTER_VALIDATE_EMAIL)) {
    respond(422, ['ok' => false, 'error' => 'invalid']);
}
if (!in_array($lead['budget'], $budgets, true)) {
    $lead['budget'] = '';
}
$foundUsOptions = ['', 'Google search', 'AI assistant (ChatGPT, Gemini, Claude or similar)', 'LinkedIn', 'Instagram', 'Referral from someone', 'Other'];
if (!in_array($lead['found_us'], $foundUsOptions, true)) {
    $lead['found_us'] = '';
}

// Simple rate limit: 5 submissions per IP per 10 minutes.
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '|mass-lead');
$rateFile = sys_get_temp_dir() . '/mass-lead-' . substr($ipHash, 0, 24) . '.json';
$now = time();
$recent = [];
if (is_file($rateFile)) {
    $recent = array_filter((array) json_decode((string) file_get_contents($rateFile), true), fn($t) => is_int($t) && $t > $now - 600);
}
if (count($recent) >= 5) {
    respond(429, ['ok' => false, 'error' => 'rate_limited']);
}
$recent[] = $now;
@file_put_contents($rateFile, json_encode(array_values($recent)), LOCK_EX);

// 1. Save to the Google Sheet through the Apps Script web app.
$savedToSheet = false;
if ($sheetUrl !== '' && $sheetSecret !== '' && function_exists('curl_init')) {
    $ch = curl_init($sheetUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($lead + ['secret' => $sheetSecret]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true, // Apps Script answers with a redirect.
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
    ]);
    $result = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $decoded = is_string($result) ? json_decode($result, true) : null;
    $savedToSheet = $status === 200 && is_array($decoded) && ($decoded['ok'] ?? false) === true;
}

// 2. Email a copy to MASS.
$clean = fn(string $v): string => str_replace(["\r", "\n"], ' ', $v);
$subject = 'Website lead: ' . $clean($lead['name']) . ($lead['company'] !== '' ? ' (' . $clean($lead['company']) . ')' : '');
$body = implode("\n", [
    'Name: ' . $lead['name'],
    'Email: ' . $lead['email'],
    'Company: ' . $lead['company'],
    'Budget: ' . $lead['budget'],
    'Found us via: ' . $lead['found_us'],
    'Page: ' . $lead['page'],
    'Referrer: ' . $lead['referrer'],
    'UTM: ' . trim($lead['utm_source'] . ' / ' . $lead['utm_medium'] . ' / ' . $lead['utm_campaign'], ' /'),
    'Saved to lead sheet: ' . ($savedToSheet ? 'yes' : 'NO, check the sheet webhook'),
    '',
    $lead['message'],
]);
$headers = [
    'From: MASS website <' . $clean($fromEmail) . '>',
    'Reply-To: ' . $clean($lead['email']),
    'Content-Type: text/plain; charset=UTF-8',
];
$emailed = @mail($notifyEmail, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

if ($savedToSheet || $emailed) {
    respond(200, ['ok' => true]);
}
respond(502, ['ok' => false, 'error' => 'not_saved']);
