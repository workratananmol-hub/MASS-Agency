<?php
/*
 * MASS contact form endpoint.
 *
 * Receives the contact form as JSON, checks it, appends it to the
 * "MASS Website Leads" Google Sheet through a Google Apps Script web app, and
 * emails a copy to info@mass.llc (authenticated SMTP when configured, else a
 * best-effort PHP mail()). Answers {"ok":true} only when the sheet confirmed
 * the save or the SMTP server accepted the email; otherwise 502 {"ok":false}
 * and the page falls back to the prepared email. PHP mail() returning true
 * only means "queued locally", so it never counts as success.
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
$smtpHost = (string) ($config['smtp_host'] ?? 'smtp.hostinger.com');
$smtpPort = (int) ($config['smtp_port'] ?? 465);
$smtpUser = (string) ($config['smtp_user'] ?? '');
$smtpPass = (string) ($config['smtp_pass'] ?? '');

/** Log a short failure reason code. Never log lead content, secrets or URLs. */
function lead_log(string $code): void
{
    error_log('mass-lead: ' . preg_replace('/[^a-z0-9_]/', '', strtolower($code)));
}

/** Strict single-address check, safe to place in a mail header. */
function safe_email(string $value): string
{
    $value = trim(str_replace(["\r", "\n", "\0"], '', $value));
    if ($value === '' || strlen($value) > 254) {
        return '';
    }
    if (!preg_match('/^[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+$/', $value)) {
        return '';
    }
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false ? $value : '';
}

/**
 * Send one plain-text email through authenticated SMTP (implicit TLS on 465,
 * or any other port via ssl://). Returns '' on success, else a reason code.
 */
function smtp_send(string $host, int $port, string $user, string $pass, string $from, string $to, string $replyTo, string $subject, string $body): string
{
    $host = preg_replace('/[^A-Za-z0-9.-]/', '', $host) ?? '';
    if ($host === '' || $port < 1 || $port > 65535 || $from === '' || $to === '') {
        return 'smtp_config';
    }
    $context = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host]]);
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client('ssl://' . $host . ':' . $port, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
    if (!is_resource($socket)) {
        return 'smtp_connect';
    }
    stream_set_timeout($socket, 8);

    // Read a (possibly multi-line) reply and return its 3-digit code, or 0.
    $read = function () use ($socket): int {
        $code = 0;
        for ($i = 0; $i < 50; $i++) {
            $line = fgets($socket, 1024);
            if ($line === false) {
                return 0;
            }
            $code = (int) substr($line, 0, 3);
            if (strlen($line) < 4 || $line[3] !== '-') {
                return $code;
            }
        }
        return 0;
    };
    $cmd = function (string $line, array $expect, string $reason) use ($socket, $read): string {
        if (@fwrite($socket, $line . "\r\n") === false) {
            return $reason . '_write';
        }
        $code = $read();
        return in_array($code, $expect, true) ? '' : $reason . '_' . $code;
    };

    $fail = '';
    if ($read() !== 220) {
        $fail = 'smtp_greeting';
    }
    $steps = [
        ['EHLO mass.llc', [250], 'smtp_ehlo'],
        ['AUTH LOGIN', [334], 'smtp_auth'],
        [base64_encode($user), [334], 'smtp_auth_user'],
        [base64_encode($pass), [235], 'smtp_auth_pass'],
        ['MAIL FROM:<' . $from . '>', [250], 'smtp_mail_from'],
        ['RCPT TO:<' . $to . '>', [250, 251], 'smtp_rcpt'],
        ['DATA', [354], 'smtp_data'],
    ];
    foreach ($steps as [$line, $expect, $reason]) {
        if ($fail !== '') {
            break;
        }
        $fail = $cmd($line, $expect, $reason);
    }

    if ($fail === '') {
        $headers = [
            'Date: ' . date('r'),
            'From: MASS website <' . $from . '>',
            'To: <' . $to . '>',
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@mass.llc>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: quoted-printable',
        ];
        if ($replyTo !== '') {
            $headers[] = 'Reply-To: <' . $replyTo . '>';
        }
        $text = str_replace(["\r\n", "\r"], "\n", $body);
        $text = quoted_printable_encode(str_replace("\n", "\r\n", $text));
        // Dot-stuffing: a line starting with "." gets a second ".".
        $text = preg_replace('/^\./m', '..', $text) ?? $text;
        $message = implode("\r\n", $headers) . "\r\n\r\n" . $text . "\r\n.";
        $fail = $cmd($message, [250], 'smtp_send');
    }
    @fwrite($socket, "QUIT\r\n");
    @fclose($socket);
    return $fail;
}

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

$budgets = [
    '',
    'INR ₹30,000–₹50,000', 'INR ₹50,000–₹1,00,000', 'INR ₹1,00,000–₹2,50,000', 'INR ₹2,50,000+',
    'USD Under $15,000', 'USD $15,000–$50,000', 'USD $50,000–$100,000', 'USD $100,000+',
];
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
// Counts only when Apps Script answers HTTP 2xx with JSON {"ok":true}
// (see integrations/google-sheet-lead-webhook.gs).
$savedToSheet = false;
if ($sheetUrl === '' || $sheetSecret === '') {
    lead_log('sheet_not_configured');
} elseif (!function_exists('curl_init')) {
    lead_log('sheet_no_curl');
} else {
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
    if ($result === false) {
        lead_log('sheet_curl_error');
    } elseif ($status < 200 || $status > 299) {
        lead_log('sheet_http_' . $status);
    } elseif (!is_array($decoded) || (($decoded['ok'] ?? null) !== true && ($decoded['success'] ?? null) !== true)) {
        $error = is_array($decoded) && is_string($decoded['error'] ?? null) ? '_' . $decoded['error'] : '';
        lead_log('sheet_not_ok' . substr($error, 0, 30));
    } else {
        $savedToSheet = true;
    }
}

// 2. Email a copy to MASS.
$clean = fn(string $v): string => str_replace(["\r", "\n", "\0"], ' ', $v);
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
$safeFrom = safe_email($fromEmail);
$safeTo = safe_email($notifyEmail);
$safeReplyTo = safe_email($lead['email']); // Reply-To only after strict validation.

$emailed = false;
if ($smtpUser !== '' && $smtpPass !== '') {
    // Authenticated SMTP: a 250 after DATA is a real acceptance by the mail server.
    $smtpError = smtp_send($smtpHost, $smtpPort, $smtpUser, $smtpPass, $safeFrom, $safeTo, $safeReplyTo, $subject, $body);
    if ($smtpError === '') {
        $emailed = true;
    } else {
        lead_log($smtpError);
    }
} else {
    // No SMTP configured: best-effort PHP mail(). mail() returning true only
    // means "accepted locally", so it never counts as the lead being saved.
    lead_log('smtp_not_configured');
    if ($safeFrom !== '' && $safeTo !== '') {
        $headers = ['From: MASS website <' . $safeFrom . '>', 'Content-Type: text/plain; charset=UTF-8'];
        if ($safeReplyTo !== '') {
            $headers[] = 'Reply-To: ' . $safeReplyTo;
        }
        if (!@mail($safeTo, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers))) {
            lead_log('mail_fallback_failed');
        }
    }
}

if ($savedToSheet || $emailed) {
    respond(200, ['ok' => true]);
}
lead_log('lead_not_saved');
respond(502, ['ok' => false, 'error' => 'not_saved']);
