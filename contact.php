<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'error: method not allowed';
    exit;
}

$name    = htmlspecialchars(trim($_POST['name'] ?? ''));
$email   = htmlspecialchars(trim($_POST['email'] ?? ''));
$subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

if (!$name || !$email || !$subject || !$message) {
    http_response_code(400);
    echo 'error: missing fields';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'error: invalid email';
    exit;
}

// ── Gmail SMTP credentials ──────────────────────────────────────────
$gmailUser = 'bemnetberhanu98@gmail.com'; // your Gmail address
$gmailPass = 'tcjy pqhn wphk iftv';    // your 16-character Gmail App Password
// ────────────────────────────────────────────────────────────────────

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $gmailUser;
    $mail->Password   = $gmailPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom($gmailUser, 'Portfolio Contact Form');
    $mail->addAddress($gmailUser, 'Bemnet Berhanu');
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(false);
    $mail->Subject = "Portfolio Contact: $subject";
    $mail->Body    = "You have a new message from your portfolio.\n\n"
                   . "Name:    $name\n"
                   . "Email:   $email\n"
                   . "Subject: $subject\n\n"
                   . "Message:\n$message";

    $mail->send();
    echo 'success';

} catch (Exception $e) {
    http_response_code(500);
    echo 'error: ' . $mail->ErrorInfo;
}
?>
