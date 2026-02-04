<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['sendflag'])) {

    $mail_to   = "iyaxjiji@gmail.com";
    $from_email = "iyaxes@gmail.com";

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $title   = trim($_POST['title']);
    $message = trim($_POST['message']);

    $subject = "New Contact Form Message - JessvilleTech";

    $body  = "Name: $name\r\n";
    $body .= "Email: $email\r\n\r\n";
    $body .= $message;

    $headers  = "From: JessvilleTech <$from_email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    mail($mail_to, $subject, $body, $headers);

    header("Location: /index.php?submitted=1#contact");
    exit;
}
