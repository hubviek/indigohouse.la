<?php
/**
 * Handles the "Enquire About a Package" form embedded on the Packages page.
 * Expects POST fields: name, email, package, guests, checkin, checkout,
 * message, website (honeypot), cf-turnstile-response.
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
$package = trim((string) ($_POST['package'] ?? ''));
$guests = trim((string) ($_POST['guests'] ?? ''));
$checkin = trim((string) ($_POST['checkin'] ?? ''));
$checkout = trim((string) ($_POST['checkout'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$turnstileToken = (string) ($_POST['cf-turnstile-response'] ?? '');

if ($name === '' || $email === '') {
    json_fail('Please fill in your name and email.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_fail('Please enter a valid email address.');
}

$remoteIp = $_SERVER['REMOTE_ADDR'] ?? '';
if (!verify_turnstile($turnstileToken, $remoteIp)) {
    json_fail('Bot verification failed. Please try again.');
}

$notificationBody = '<p><strong>New package enquiry</strong></p>'
    . '<p><strong>Name:</strong> ' . h($name) . '</p>'
    . '<p><strong>Email:</strong> ' . h($email) . '</p>'
    . ($package !== '' ? '<p><strong>Package Interest:</strong> ' . h($package) . '</p>' : '')
    . ($guests !== '' ? '<p><strong>Number of Guests:</strong> ' . h($guests) . '</p>' : '')
    . ($checkin !== '' ? '<p><strong>Preferred Check-in:</strong> ' . h($checkin) . '</p>' : '')
    . ($checkout !== '' ? '<p><strong>Preferred Check-out:</strong> ' . h($checkout) . '</p>' : '')
    . ($message !== '' ? '<p><strong>Message:</strong><br>' . nl2br(h($message)) . '</p>' : '');

$sentToSales = send_via_smtp(
    MAIL_TO_ADDRESS,
    MAIL_TO_NAME,
    'New package enquiry from ' . $name,
    $notificationBody,
    $email,
    $name
);

if (!$sentToSales) {
    json_fail('Sorry, something went wrong sending your enquiry. Please try again or contact us on WhatsApp.', 500);
}

$autoReplyBody = '<p>Dear ' . h($name) . ',</p>'
    . '<p>Thank you for your interest in an Indigo House package. We\'ve received your enquiry and will put together a personalised offer within 24 hours.</p>'
    . ($package !== '' ? '<p><strong>Package Interest:</strong> ' . h($package) . '</p>' : '')
    . '<p>Warm regards,<br>Indigo House Team</p>';

send_via_smtp($email, $name, 'We\'ve received your enquiry — Indigo House', $autoReplyBody);

json_ok();
