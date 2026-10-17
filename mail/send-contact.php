<?php
/**
 * Handles the Contact page's "send us a message" form.
 * Expects POST fields: name, email, phone (optional), message, website (honeypot), cf-turnstile-response.
 */

require_once __DIR__ . '/mailer-helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_fail('Method not allowed.', 405);
}

// Honeypot: real visitors never fill this hidden field in.
if (($_POST['website'] ?? '') !== '') {
    json_ok();
}

// Email sending not wired up yet (SMTP password still a placeholder).
if (!MAIL_ENABLED) {
    json_fail(
        'Our online form is being set up. Please reach us on WhatsApp or email ' . CONTACT_FALLBACK_EMAIL . ' and we\'ll reply right away.',
        503,
        'mail_unconfigured'
    );
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$turnstileToken = (string) ($_POST['cf-turnstile-response'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    json_fail('Please fill in your name, email, and message.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_fail('Please enter a valid email address.');
}

$remoteIp = $_SERVER['REMOTE_ADDR'] ?? '';
if (!verify_turnstile($turnstileToken, $remoteIp)) {
    json_fail('Bot verification failed. Please try again.');
}

$notificationBody = '<p><strong>New contact form submission</strong></p>'
    . '<p><strong>Name:</strong> ' . h($name) . '</p>'
    . '<p><strong>Email:</strong> ' . h($email) . '</p>'
    . ($phone !== '' ? '<p><strong>Phone:</strong> ' . h($phone) . '</p>' : '')
    . '<p><strong>Message:</strong><br>' . nl2br(h($message)) . '</p>';

$sentToSales = send_via_smtp(
    MAIL_TO_ADDRESS,
    MAIL_TO_NAME,
    'New contact form message from ' . $name,
    $notificationBody,
    $email,
    $name
);

if (!$sentToSales) {
    json_fail('Sorry, something went wrong sending your message. Please try again or contact us on WhatsApp.', 500);
}

$autoReplyBody = '<p>Dear ' . h($name) . ',</p>'
    . '<p>Thank you for contacting Indigo House. We\'ve received your message and will get back to you within 24 hours.</p>'
    . '<p><strong>Your message:</strong><br>' . nl2br(h($message)) . '</p>'
    . '<p>Warm regards,<br>Indigo House Team</p>';

send_via_smtp($email, $name, 'We\'ve received your message — Indigo House', $autoReplyBody);

json_ok();
