<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/SMTP.php';

session_start();

$err = false;
$msg = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $to = 'jovichmk@gmail.com';  
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = strip_tags($_POST['message']);

    // Validate the email address
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($_POST['message']) && empty($_POST['honeypot'])) {
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jovichmk@gmail.com';  
        $mail->Password = 'hwrtjsepmboqpcuk';       
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->setFrom($email, 'Customer');
        $mail->addAddress($to);
        $mail->addReplyTo($email, 'Customer');
        $mail->Subject = 'Contact from my Personal Page';
        $mail->Body = $message;

        if (!$mail->send()) {
            $msg = 'Mailer Error: ' . $mail->ErrorInfo;
            $_SESSION['message'] = $msg;
        } else {
            $msg = 'Message sent!';
            $_SESSION['message'] = $msg;
            header('Location: ../index.php');
            die();
        }
    } else {
        $msg = 'Error: Invalid email address provided';
        $err = true;
        $_SESSION['message'] = $msg;
        header('Location: ../index.php');
        die();
    }
} else {
    $msg = 'Invalid request.';
    $_SESSION['message'] = $msg;
    header('Location: ../index.php');
    die();
}
echo $msg;

