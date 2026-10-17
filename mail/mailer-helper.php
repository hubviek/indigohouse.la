<?php
/**
 * Shared helpers for the contact and package-enquiry endpoints.
 */

define('INDIGO_MAIL', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

function json_fail(string $error, int $httpStatus = 400, string $code = 'error'): void
{
    http_response_code($httpStatus);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => $error,
        'code' => $code,
        'fallback' => [
            'email' => CONTACT_FALLBACK_EMAIL,
            'whatsapp' => CONTACT_FALLBACK_WHATSAPP,
        ],
    ]);
    exit;
}

function json_ok(): void
{
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

/**
 * Verifies a Turnstile token with Cloudflare's siteverify endpoint.
 */
function verify_turnstile(string $token, string $remoteIp): bool
{
    // Captcha not configured yet — don't block the form. The hidden honeypot
    // field in each form still filters the bulk of automated submissions.
    if (!TURNSTILE_ENABLED) {
        return true;
    }

    if ($token === '') {
        return false;
    }

    $payload = http_build_query([
        'secret' => TURNSTILE_SECRET_KEY,
        'response' => $token,
        'remoteip' => $remoteIp,
    ]);

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 10,
        ],
    ]);

    $response = @file_get_contents(
        'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        false,
        $context
    );

    if ($response === false) {
        return false;
    }

    $result = json_decode($response, true);
    return isset($result['success']) && $result['success'] === true;
}

/**
 * Sends one HTML email via the configured SMTP mailbox.
 */
function send_via_smtp(string $to, string $toName, string $subject, string $htmlBody, ?string $replyTo = null, ?string $replyToName = null): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress($to, $toName);

        if ($replyTo !== null) {
            $mail->addReplyTo($replyTo, $replyToName ?? $replyTo);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log('Mail send failed: ' . $mail->ErrorInfo);
        return false;
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
