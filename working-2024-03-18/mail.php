<?php

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];
$subject2 = "swankraft";

$mailheader = "From:".$name."<".$email.">\r\n";

$recipient = "lonn@ljholiday.com";

mail($recipient, $subject, $message, $mailheader) or die("Error!");

header('Location: thankYou.html');
exit();
?>
