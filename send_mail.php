<?php
header('Content-Type: application/json');
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'delightskcompanyltd.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@delightskcompanyltd.com';
    $mail->Password   = 'andybest@1';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('info@delightskcompanyltd.com', 'Delightsk Company Ltd');
    $mail->addReplyTo($email, $name);
    $mail->addAddress('andrewohejiedogbu@gmail.com', 'Company Support');

    $mail->isHTML(true);
    $mail->Subject = $subject ?: 'Contact Form Message';
    $mail->Body    = "
        <h3>New Contact Message</h3>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Message:</strong><br>{$message}</p>
    ";
    $mail->AltBody = "Name: {$name}\nEmail: {$email}\nMessage: {$message}";

    $mail->send();

    echo json_encode(["status" => "success", "message" => "Your message has been sent successfully!"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Message could not be sent. Error: {$mail->ErrorInfo}"]);
}
