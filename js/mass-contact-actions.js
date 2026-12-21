/* MASS quick contact actions: WhatsApp click-to-chat on every page and an
   optional booking button. Edit only the config block below.
   Styles live in /css/mass-quick-actions.css, which this script loads itself,
   so the widget looks the same on pages that don't use css/style.css. */
(() => {
  'use strict';
  const config = {
    // WhatsApp number in international format, digits only (+91 74835 09091).
    whatsappNumber: '917483509091',
    whatsappMessage: 'Hi MASS, I found you on mass.llc and would like to discuss a project.',
    // Booking link (Google Calendar appointment page). Must be https.
    // Empty means no booking button shows.
    bookingUrl: 'https://calendar.app.google/UXy6QF11ww3gush69'
  };

  const track = (name, params) => {
    if (typeof window.gtag === 'function') window.gtag('event', name, params);
  };
  const safeBookingUrl = (() => {
    try {
      const url = new URL(config.bookingUrl);
      return url.protocol === 'https:' ? url.href : '';
    } catch { return ''; }
  })();
  const whatsappUrl = 'https://wa.me/' + config.whatsappNumber.replace(/\D/g, '') + '?text=' + encodeURIComponent(config.whatsappMessage);

  const stylesheetUrl = '/css/mass-quick-actions.css?v=20261221-qa1';
  const icon = '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.7a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>';

  const actions = document.createElement('div');
  actions.className = 'mass-quick-actions';
  actions.setAttribute('aria-label', 'Contact MASS');
  actions.setAttribute('role', 'group');
  // Keep the widget hidden until its stylesheet has loaded, so it never shows
  // as unstyled text and a full-width icon if the CSS is slow or missing.
  actions.style.display = 'none';
  const sheet = document.createElement('link');
  sheet.rel = 'stylesheet';
  sheet.href = stylesheetUrl;
  sheet.addEventListener('load', () => actions.style.removeProperty('display'));
  document.head.append(sheet);

  const whatsapp = document.createElement('a');
  whatsapp.className = 'mass-whatsapp';
  whatsapp.href = whatsappUrl;
  whatsapp.target = '_blank';
  whatsapp.rel = 'noopener noreferrer';
  whatsapp.innerHTML = icon + '<span class="mass-label">WhatsApp MASS</span>';
  whatsapp.setAttribute('aria-label', 'Chat with MASS on WhatsApp (opens in a new tab)');
  whatsapp.addEventListener('click', () => track('whatsapp_click', { link_location: location.pathname }));
  actions.append(whatsapp);

  if (safeBookingUrl) {
    const booking = document.createElement('a');
    booking.className = 'mass-booking';
    booking.href = safeBookingUrl;
    booking.target = '_blank';
    booking.rel = 'noopener noreferrer';
    booking.innerHTML = '<span class="mass-label">Book a call</span>';
    booking.setAttribute('aria-label', 'Book a call with MASS (opens in a new tab)');
    booking.addEventListener('click', () => track('booking_click', { link_location: location.pathname }));
    actions.prepend(booking);
  }
  document.body.append(actions);

  // Contact page: show the inline booking link only when a booking URL is set.
  const inlineBooking = document.querySelector('#contact-booking');
  if (inlineBooking && safeBookingUrl) {
    const link = inlineBooking.querySelector('a');
    if (link) {
      link.href = safeBookingUrl;
      link.addEventListener('click', () => track('booking_click', { link_location: location.pathname }));
    }
    inlineBooking.hidden = false;
  }
  const inlineWhatsapp = document.querySelector('#contact-whatsapp');
  if (inlineWhatsapp) {
    inlineWhatsapp.href = whatsappUrl;
    inlineWhatsapp.addEventListener('click', () => track('whatsapp_click', { link_location: location.pathname }));
  }
})();
