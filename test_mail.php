<?php

require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';
require __DIR__ . '/PHPMailer/src/Exception.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'yourgmail@gmail.com';
    $mail->Password = 'your_app_password';

    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'TaskSphere Pro');
    $mail->addAddress('receiver@gmail.com');

    $mail->Subject = 'Test Email';
    $mail->Body = 'PHPMailer is working 🎉';

    $mail->send();

    echo "Email Sent Successfully";

} catch (Exception $e) {
    echo "Email failed: " . $e->getMessage();
}