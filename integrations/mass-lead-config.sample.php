<?php
// Copy to mass-lead-config.php ONE LEVEL ABOVE public_html on Hostinger
// (for example domains/mass.llc/mass-lead-config.php). Never commit the real file.
return [
    // Web app URL from Apps Script > Deploy > Manage deployments (ends in /exec).
    'sheet_webhook_url' => 'https://script.google.com/macros/s/REPLACE_WITH_DEPLOYMENT_ID/exec',
    // Same long random value as the LEAD_SECRET script property in Apps Script.
    'sheet_secret' => 'REPLACE_WITH_A_LONG_RANDOM_SECRET',
    // Where lead emails go, and the sender address (must be a mass.llc mailbox on Hostinger).
    'notify_email' => 'info@mass.llc',
    'from_email' => 'info@mass.llc',
    // Optional authenticated SMTP (recommended). Used only when smtp_user AND
    // smtp_pass are both filled in. Hostinger: smtp.hostinger.com, port 465 (SSL).
    // smtp_user is normally the same mailbox as from_email.
    'smtp_host' => 'smtp.hostinger.com',
    'smtp_port' => 465,
    'smtp_user' => '',
    'smtp_pass' => '',
];
