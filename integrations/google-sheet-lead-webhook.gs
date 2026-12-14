/**
 * MASS website leads -> Google Sheet.
 *
 * Paste this into a new Apps Script project (script.google.com) signed in as
 * the Google account that owns the "MASS Website Leads" sheet, then follow
 * integrations/LEADS_SETUP.md. The website's /api/lead.php posts each lead here.
 */
const SHEET_ID = '1_tILWcznzfOi8noZ_uffIep9GvG6ck75-8N94MfkiHQ';
const SHEET_NAME = 'Sheet1';

function doPost(e) {
  const secret = PropertiesService.getScriptProperties().getProperty('LEAD_SECRET');
  let data;
  try {
    data = JSON.parse(e.postData.contents);
  } catch (err) {
    return json_({ ok: false, error: 'bad_json' });
  }
  if (!secret || data.secret !== secret) return json_({ ok: false, error: 'forbidden' });

  const lock = LockService.getScriptLock();
  lock.waitLock(10000);
  try {
    const sheet = SpreadsheetApp.openById(SHEET_ID).getSheetByName(SHEET_NAME);
    sheet.appendRow([
      new Date(),
      cell_(data.name),
      cell_(data.email),
      cell_(data.company),
      cell_(data.budget),
      cell_(data.found_us),
      cell_(data.message),
      cell_(data.page),
      cell_(data.referrer),
      cell_(data.utm_source),
      cell_(data.utm_campaign),
      cell_(data.country),
      'New'
    ]);
  } finally {
    lock.releaseLock();
  }
  return json_({ ok: true });
}

// Stop a lead's text being read as a spreadsheet formula.
function cell_(value) {
  const text = String(value == null ? '' : value).slice(0, 5000);
  return /^[=+\-@]/.test(text) ? "'" + text : text;
}

function json_(body) {
  return ContentService.createTextOutput(JSON.stringify(body)).setMimeType(ContentService.MimeType.JSON);
}
