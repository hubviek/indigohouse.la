<?php
/**
 * Mail + Turnstile configuration.
 *
 * Fill in the real values below before going live. Nothing in this file
 * should ever be sent to the browser — mail/.htaccess blocks direct
 * requests to it, and mail/mailer-helper.php only ever include()s it.
 *
 * GRACEFUL DEGRADATION
 * --------------------
 * Any value still containing "REPLACE_WITH" is treated as "not configured":
 *   - TURNSTILE_ENABLED stays false, so the captcha is skipped (the hidden
 *     honeypot field still filters the vast majority of bots).
 *   - MAIL_ENABLED stays false, so the endpoints return a clean
 *     "mail_unconfigured" result instead of a confusing server error, and the
 *     website form offers a direct WhatsApp / email fallback.
 * Set both secrets below and everything turns on automatically — no code change.
 */

defined('INDIGO_MAIL') or die('Direct access not permitted.');

function indigo_is_placeholder(string $value): bool
{
    return $value === '' || stripos($value, 'REPLACE_WITH') !== false;
}

// --- cPanel mailbox SMTP (Email Accounts -> sales@indigohouse.la) ---
define('SMTP_HOST', 'mail.indigohouse.la');   // usually mail.yourdomain.com, or the server hostname your host gave you
define('SMTP_PORT', 587);                     // 587 for STARTTLS, or 465 for SMTPS (implicit SSL)
define('SMTP_SECURE', 'tls');                 // 'tls' for port 587, 'ssl' for port 465
define('SMTP_USERNAME', 'sales@indigohouse.la');
define('SMTP_PASSWORD', 'REPLACE_WITH_MAILBOX_PASSWORD');

define('MAIL_FROM_ADDRESS', 'sales@indigohouse.la');
define('MAIL_FROM_NAME', 'Indigo House');
define('MAIL_TO_ADDRESS', 'sales@indigohouse.la');
define('MAIL_TO_NAME', 'Indigo House Sales');

// Public fallback contact shown if email is not yet wired up (also used by the
// no-JavaScript fallback and the front-end error state).
define('CONTACT_FALLBACK_EMAIL', 'sales@indigohouse.la');
define('CONTACT_FALLBACK_WHATSAPP', '8562091222818');

// --- Cloudflare Turnstile secret key (dashboard.cloudflare.com -> Turnstile) ---
// This is the SECRET key, not the site key. The site key is public and lives
// in the HTML (data-sitekey="...") on each page with a form.
define('TURNSTILE_SECRET_KEY', 'REPLACE_WITH_TURNSTILE_SECRET_KEY');

// Derived enable flags — do not edit.
define('MAIL_ENABLED', !indigo_is_placeholder(SMTP_PASSWORD));
define('TURNSTILE_ENABLED', !indigo_is_placeholder(TURNSTILE_SECRET_KEY));
