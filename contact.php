<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $number  = htmlspecialchars($_POST['number']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "snooppac24@gmail.com";  
    $header = "From: $email";
    $body = "
        New Contact Message from Portfolio

        Name: $name
        Email: $email
        Mobile: $number
        Subject: $subject
        Message: 
        $message
    ";

    if (mail($to, $subject, $body, $header)) {
        echo "<script>alert('Message Sent Successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Message Failed to Send.'); window.location.href='index.html';</script>";
    }
}
?>
