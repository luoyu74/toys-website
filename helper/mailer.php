<?php

require_once __DIR__ . '/app_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../phpmailer/src/Exception.php';
require_once __DIR__ . '/../phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/src/SMTP.php';

/**
 * Send an email using PHPMailer with common SMTP settings.
 *
 * @param string $toEmail
 * @param string $toName
 * @param string $subject
 * @param string $htmlBody
 * @param string $altBody
 * @return bool true on success, false on failure
 */
function send_app_mail(string $toEmail, string $toName, string $subject, string $htmlBody, string $altBody = ''): bool
{
    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = app_config('SMTP_HOST');
        $mail->SMTPAuth   = true;
        $mail->Username = app_config('SMTP_USERNAME');
        $mail->Password = app_config('SMTP_PASSWORD');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) app_config('SMTP_PORT', '587');

        // Sender & recipient
        $mail->setFrom(app_config('MAIL_FROM_ADDRESS', 'shop@example.com'), app_config('MAIL_FROM_NAME', 'Toy World'));
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
