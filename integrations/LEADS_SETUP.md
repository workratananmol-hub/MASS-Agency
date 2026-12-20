# Website leads: setup

The contact form posts to `/api/lead.php`. It saves each lead to the
"MASS Website Leads" Google Sheet and emails a copy to info@mass.llc.

`/api/lead.php` answers `{"ok":true}` only when the lead is really saved:

- the sheet webhook answered HTTP 2xx with JSON `{"ok":true}`, or
- the authenticated SMTP server accepted the email (250 after DATA).

Otherwise it answers 502 `{"ok":false}` and the visitor gets the prepared-email
fallback, so no lead is lost. PHP `mail()` is only a best-effort extra when SMTP
is not configured; it never counts as success, because `true` from `mail()` only
means the message was queued on the server.

Sheet: https://docs.google.com/spreadsheets/d/1_tILWcznzfOi8noZ_uffIep9GvG6ck75-8N94MfkiHQ/edit

## One-time steps (about 10 minutes)

1. Open https://script.google.com in the Google account that owns the sheet,
   create a new project named "MASS lead webhook", and paste
   `google-sheet-lead-webhook.gs` into `Code.gs`.
2. Project Settings > Script properties > add `LEAD_SECRET` with a long random
   value (40+ characters).
3. Deploy > New deployment > type "Web app". Execute as: Me. Who has access:
   Anyone. Approve the permission prompt. Copy the web app URL (ends in `/exec`).
4. Copy `mass-lead-config.sample.php` to `mass-lead-config.php`, fill in the URL
   and the same secret, and upload it with Hostinger File Manager to the folder
   that CONTAINS `public_html` (not inside it).
5. Optional but recommended, authenticated SMTP: in the same
   `mass-lead-config.php` fill in `smtp_user` (the mailbox, normally the same as
   `from_email`) and `smtp_pass` (that mailbox's password from Hostinger
   hPanel > Emails). Defaults: `smtp_host` = `smtp.hostinger.com`, `smtp_port` =
   `465` (implicit TLS). SMTP is used only when both user and password are set.
6. Deploy the site release as usual (the ZIP now includes `/api/lead.php`).
7. Test: send one brief from https://mass.llc/contact and check the sheet and
   the info@mass.llc inbox.

## Troubleshooting

Each failure writes one short reason code to the PHP error log (prefix
`mass-lead:`), with no lead content, secrets or URLs. Examples:
`sheet_not_configured`, `sheet_http_403`, `sheet_not_ok_forbidden`,
`smtp_not_configured`, `smtp_connect`, `smtp_auth_pass_535`, `lead_not_saved`.

## Budget field

The budget select offers INR and USD ranges. Each submitted value starts with
its currency (for example `INR ₹30,000–₹50,000` or `USD Under $15,000`).
`/api/lead.php` accepts only the values listed in its `$budgets` array; keep it
in step with the options in `contact.html`.

## Booking button

`bookingUrl` at the top of `js/mass-contact-actions.js` holds the booking link
(currently the Google Calendar appointment page). Empty means no booking button
shows. WhatsApp uses +91 74835 09091 from the same file.

## GA4 key events (GA4 Admin > Events)

Mark these as key events once they appear: `generate_lead`, `whatsapp_click`,
`booking_click`. `contact_email_prepared` and `form_error` (params: `form`,
`reason` = `http_<status>`, `invalid_response`, `timeout` or `network`) stay
normal events.
