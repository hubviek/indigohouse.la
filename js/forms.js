/* ── Shared contact / package-enquiry form submission ──
 *
 * Works in three modes automatically:
 *   1. Fully configured (SMTP + Turnstile) — posts to PHP, sends email.
 *   2. Turnstile not set yet          — captcha widget is removed, honeypot still runs.
 *   3. Email not wired up yet         — offers a one-tap WhatsApp / email fallback
 *                                        so no enquiry is ever lost.
 */

var CF_FALLBACK_EMAIL = 'sales@indigohouse.la';
var CF_FALLBACK_WHATSAPP = '8562091222818';

function cfIsPlaceholder(value) {
  return !value || /replace_with/i.test(value);
}

/* Remove any Turnstile widget that only has a placeholder site key, and only
 * pull in Cloudflare's script once a real site key is present. */
function cfInitTurnstile() {
  var widgets = document.querySelectorAll('.cf-turnstile');
  var needsScript = false;

  Array.prototype.forEach.call(widgets, function (widget) {
    var key = widget.getAttribute('data-sitekey') || '';
    if (cfIsPlaceholder(key)) {
      var wrap = widget.closest('.cf-turnstile-wrap');
      (wrap || widget).remove();
    } else {
      needsScript = true;
    }
  });

  if (needsScript && !document.getElementById('cf-turnstile-script')) {
    var script = document.createElement('script');
    script.id = 'cf-turnstile-script';
    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
  }
}

function cfSetLoading(form, loading) {
  var btn = form.querySelector('.eq-submit');
  if (!btn) return;
  if (loading) {
    btn.dataset.originalText = btn.dataset.originalText || btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Sending…';
  } else {
    btn.disabled = false;
    if (btn.dataset.originalText) btn.textContent = btn.dataset.originalText;
  }
}

function cfHideError(form) {
  var errorEl = form.querySelector('.eq-error');
  if (errorEl) errorEl.style.display = 'none';
}

function cfShowError(form, message) {
  var errorEl = form.querySelector('.eq-error');
  if (!errorEl) return;
  errorEl.textContent = message;
  errorEl.style.display = 'block';
}

/* Build a prefilled WhatsApp / email fallback straight from the form so a
 * visitor can still get through even when the server-side mailer is offline. */
function cfBuildFallback(form) {
  var data = new FormData(form);
  var get = function (name) {
    return (data.get(name) || '').toString().trim();
  };

  var name = get('name');
  var lines = [];
  if (name) lines.push('Name: ' + name);
  if (get('email')) lines.push('Email: ' + get('email'));
  if (get('phone')) lines.push('Phone: ' + get('phone'));
  if (get('package')) lines.push('Package: ' + get('package'));
  if (get('guests')) lines.push('Guests: ' + get('guests'));
  if (get('checkin')) lines.push('Check-in: ' + get('checkin'));
  if (get('checkout')) lines.push('Check-out: ' + get('checkout'));
  if (get('message')) lines.push('Message: ' + get('message'));

  var subject = 'Website enquiry from ' + (name || 'the Indigo House website');
  var body = lines.join('\n');

  return {
    mailto:
      'mailto:' +
      CF_FALLBACK_EMAIL +
      '?subject=' +
      encodeURIComponent(subject) +
      '&body=' +
      encodeURIComponent(body),
    whatsapp:
      'https://wa.me/' +
      CF_FALLBACK_WHATSAPP +
      '?text=' +
      encodeURIComponent(subject + '\n\n' + body),
  };
}

/* Error state that also offers the WhatsApp / email fallback links. */
function cfShowFallback(form, message) {
  var errorEl = form.querySelector('.eq-error');
  if (!errorEl) return;

  var links = cfBuildFallback(form);
  errorEl.textContent = '';

  var text = document.createElement('span');
  text.textContent = message + ' ';
  errorEl.appendChild(text);

  var wa = document.createElement('a');
  wa.href = links.whatsapp;
  wa.target = '_blank';
  wa.rel = 'noopener';
  wa.textContent = 'Message us on WhatsApp';
  errorEl.appendChild(wa);

  errorEl.appendChild(document.createTextNode(' or '));

  var mail = document.createElement('a');
  mail.href = links.mailto;
  mail.textContent = 'email ' + CF_FALLBACK_EMAIL;
  errorEl.appendChild(mail);

  errorEl.appendChild(document.createTextNode('.'));
  errorEl.style.display = 'block';
}

function cfResetTurnstile(form) {
  var widget = form.querySelector('.cf-turnstile');
  if (widget && window.turnstile) {
    try {
      window.turnstile.reset(widget);
    } catch (e) {
      /* widget not ready yet — nothing to reset */
    }
  }
}

function postForm(url, form) {
  var formData = new FormData(form);
  var widget = form.querySelector('.cf-turnstile');
  if (widget && window.turnstile) {
    formData.set('cf-turnstile-response', window.turnstile.getResponse(widget) || '');
  }
  return fetch(url, { method: 'POST', body: formData }).then(function (res) {
    var type = res.headers.get('content-type') || '';
    if (type.indexOf('application/json') === -1) {
      // The server didn't answer with our JSON API. Most common cause in
      // local dev: a static server (python http.server, VS Code Live Server)
      // that can't execute the PHP endpoints. Surface it clearly and fall
      // back to WhatsApp / email instead of a generic error.
      if (window.console && console.warn) {
        console.warn(
          '[indigo] The form endpoint did not return JSON. Serve the site ' +
            'with PHP (e.g. `npm run dev`) so mail/*.php can run.'
        );
      }
      return { success: false, code: 'no_php', error: 'Form service unavailable.' };
    }
    return res.json().catch(function () {
      return { success: false, code: 'no_php', error: 'Unexpected server response.' };
    });
  });
}

function cfHandleSubmit(event, url, successElId) {
  event.preventDefault();
  var form = event.target;
  cfHideError(form);
  cfSetLoading(form, true);

  postForm(url, form)
    .then(function (result) {
      cfSetLoading(form, false);

      if (result.success) {
        Array.prototype.forEach.call(form.elements, function (el) {
          el.disabled = true;
        });
        var submitBtn = form.querySelector('.eq-submit');
        if (submitBtn) submitBtn.style.display = 'none';
        var successEl = document.getElementById(successElId);
        if (successEl) successEl.style.display = 'block';
        return;
      }

      if (result.code === 'mail_unconfigured') {
        cfShowFallback(
          form,
          'Our online form is being set up — but you can still reach us in one tap:'
        );
      } else if (result.code === 'no_php') {
        cfShowFallback(
          form,
          'The form service isn\'t available right now — reach us directly:'
        );
      } else {
        cfShowError(form, result.error || 'Something went wrong. Please try again.');
      }
      cfResetTurnstile(form);
    })
    .catch(function () {
      cfSetLoading(form, false);
      cfShowFallback(
        form,
        'We couldn\'t send that just now. Please reach us directly:'
      );
    });
}

function submitContactForm(event) {
  cfHandleSubmit(event, 'mail/send-contact.php', 'contact-success');
}

function submitEnquiryForm(event) {
  cfHandleSubmit(event, 'mail/send-enquiry.php', 'eq-success');
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', cfInitTurnstile);
} else {
  cfInitTurnstile();
}
