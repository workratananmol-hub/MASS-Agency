# Website leads: setup

The contact form posts to `/api/lead.php`. It saves each lead to the
"MASS Website Leads" Google Sheet and emails a copy to info@mass.llc. If both
fail, the visitor gets the old prepared-email flow, so no lead is lost.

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
5. Deploy the site release as usual (the ZIP now includes `/api/lead.php`).
6. Test: send one brief from https://mass.llc/contact and check the sheet and
   the info@mass.llc inbox.

## Booking button

Set `bookingUrl` at the top of `js/mass-contact-actions.js` to the Cal.com link.
Empty means no booking button shows. WhatsApp uses +91 74835 09091 from the same file.

## GA4 key events (GA4 Admin > Events)

Mark these as key events once they appear: `generate_lead`, `whatsapp_click`,
`booking_click`. `contact_email_prepared` stays a normal event.
