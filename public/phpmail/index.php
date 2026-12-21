    <?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'vendor/autoload.php'; // Path to Composer's autoloader

    $mail = new PHPMailer(true); // Enable exceptions
    
    // MAIL_MAILER=smtp
    // MAIL_HOST=bh-ht-12.webhostbox.net
    // MAIL_PORT=587
    // MAIL_USERNAME=pmz@management.5gsoftware.net
    // MAIL_PASSWORD="3;GNwI2hn5v-"
    // MAIL_ENCRYPTION=tls
    // MAIL_FROM_ADDRESS=pmz@management.5gsoftware.net
    // MAIL_FROM_NAME="PMZ"

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'management.5gsoftware.net'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'pmz@management.5gsoftware.net';
        $mail->Password = '3;GNwI2hn5v-';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // or PHPMailer::ENCRYPTION_SMTPS
        $mail->Port = 587; // or 465 for SMTPS

        // Recipients
        $mail->setFrom('pmz@management.5gsoftware.net', 'Your Name');
        $mail->addAddress('randhir.zabingo@gmail.com', 'Recipient Name');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'PHPMailer Test Email';
        $mail->Body    = 'This is an **HTML** email sent with PHPMailer.';
        $mail->AltBody = 'This is the plain text version for non-HTML email clients.';

        // Attachments (optional)
        // $mail->addAttachment('/path/to/your/file.pdf');

        $mail->send();
        echo 'Email sent successfully!';
    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
    ?>