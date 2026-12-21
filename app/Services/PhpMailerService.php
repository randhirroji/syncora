<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class PhpMailerService
{
    public function sendMail($to, $subject, $body)
    {
        $mail = new PHPMailer(true);

        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'management.5gsoftware.net';
            $mail->SMTPAuth = true;
            $mail->Username = 'pmz@management.5gsoftware.net';
            $mail->Password = '3;GNwI2hn5v-';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender and recipient
            $mail->setFrom('pmz@management.5gsoftware.net', 'PMZ');
            $mail->addAddress($to);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body);

            // Send it!
            $mail->send();
            return true;

        } catch (Exception $e) {
            \Log::error('PHPMailer Error: ' . $mail->ErrorInfo);
            return false;
        }
    }
}
