# Restore after Meta App Review

Removed on 17 Dec 2026 (base commit 3d46e85) at Ratss's request, so mass.llc shows only
the Udyam name (MASS) and the Indian phone during Meta business verification and App Review.

Restore only after Meta App Review is approved, not on a fixed date.
Keep for good: legal name MASS, the Patna registered address, /privacy-policy and /terms.

## 1. "MA Software Solutions" (brand name)

| Where | Before | Now |
|---|---|---|
| Footer watermark, 26 pages (404 and the blog posts have none) | `<div class="footer__watermark" aria-hidden="true">MA Software Solutions</div>` | same div with `MASS` |
| about.html, "Founded in 2022" section | `It trades as MASS; social accounts also use MA Software Solutions. LinkedIn lists ...` | `It trades as MASS. LinkedIn lists ...` |

Not changed: the Instagram and Threads links (`instagram.com/ma_software_solutions/`,
`threads.com/@ma_software_solutions`) in footers and in schema `sameAs`. They are the real
account addresses; changing them would break the links.

## 2. US phone +1 540 488 7038

| Where | Before |
|---|---|
| Footer contact, all 38 pages with a footer | `<p><a href="tel:+15404887038">+1 540 488 7038</a></p>` (between the work email and the India phone) |
| contact.html, both contact lists (2 places) | `<div>\n  <dt>Phone — United States</dt>\n  <dd><a href="tel:+15404887038">+1 540 488 7038</a></dd>\n</div>` (before "Phone — India") |
| contact.html meta description (and md/contact.md) | `... Email info@mass.llc or call +1 540 488 7038.` (now `... or WhatsApp +91 7483509091.`) |
| about.html "Official contact" block | `<p><a href="mailto:info@mass.llc">info@mass.llc</a><br><a href="tel:+15404887038">+1 540 488 7038</a></p>` |
| Schema Organization `telephone` (index.html, about.html, contact.html) and contact.html contactPoint `telephone` | `["+1-540-488-7038","+91-7483509091"]` (now `"+91-7483509091"`) |
| usa.html FAQ "Does MASS have a U.S. office?" (and md/usa.md) | `... lists the registered address, email, a U.S. phone number and WhatsApp.` (now `email, phone and WhatsApp`) |
| llms.txt contact line | `\| United States: +1 540 488 7038 \| India: +91 7483509091` (now `\| India: +91 7483509091`) |
| scripts/seo-audit.mjs `validOrganisationPhones` | kept `+15404887038` in the allowlist, so restoring needs no audit change |

## How to restore

1. Reverse each "Now" back to "Before" above, then `npm run md:build`.
2. `npm run seo:audit` and `npm run md:check`, commit, merge to main (goes live).
3. Check the footer, /contact and /about on desktop and phone.
