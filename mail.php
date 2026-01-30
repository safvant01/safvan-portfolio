<?php
// get data from form
$name = $_POST['name'];
$email = $_POST['number'];
$message = $_POST['message'];
$number = $_POST['email'];

$to = "safvan1375@gmail.com";
$subject = "Mail From safvan";

$txt = "Name = " . $name . "\r\n Email = " . $email . "\r\n Message =" . $message .
       "\r\n Subject =" . $subject . "\r\n Number =" . $number;

$headers = "From: safvan1375@gmail.com" . "\r\n" .
           "CC: safvan1375@gmail.com";

if ($email != NULL) {
    mail($to, $subject, $txt, $headers);
}

// redirect
header("Location: index.html");
?>