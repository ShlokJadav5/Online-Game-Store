<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Use Google's SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'shlokjadav1234@gmail.com'; // Your Gmail address
    $mail->Password = 'ckdg ldex kkvn pgew'; // Use App Password from Google
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587; // Use 465 for SSL

    $mail->setFrom('shlokjadav1234@gmail.com', 'Your Name');
    $mail->addAddress('recipient-email@example.com'); // Replace with recipient email
    $mail->Subject = 'Test Email';
    $mail->Body = 'This is a test email from PHPMailer using Gmail SMTP.';

    if ($mail->send()) {
        echo "Email sent successfully!";
    } else {
        echo "Failed to send email!";
    }
} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}

?>


<!-- ckdg ldex kkvn pgew -->