<?php
// contact-mailer.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = isset($_POST['name']) ? trim($_POST['name']) : '';
    $phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    $to = 'info@rmlnashamuktikendra.com'; // Change to your receiving email
    $subject = "New Contact Form Submission from $name";
    $body = "<h2>Contact Form Submission</h2>"
          . "<b>Name:</b> $name<br>"
          . "<b>Phone:</b> $phone<br>"
          . "<b>Email:</b> $email<br>"
          . "<b>Message:</b><br>" . nl2br(htmlspecialchars($message));
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: RML Website <no-reply@rmlnashamuktikendra.com>\r\n";
    if (mail($to, $subject, $body, $headers)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}
