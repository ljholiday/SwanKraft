<?php

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$mailheader = "From:".$name."<".$email.">\r\n";

$recipient = "lonn@ljholiday.com";

mail($recipient, $subject, $message, $mailheader) or die("Error!");

echo'

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SwanKraft: Introducing the Swan Dinghy</title>
<link rel="stylesheet" href="assets/css/style.css"> 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
  <div class="logo">
    <a href="https://swankraft.com"><img alt="logo" src="assets/img/logo.png"></a>
  </div>
  <nav>
    <ul>
    <li><a href="https://swankraft.com">Home</a></li>
    <li><a href="form.html" class="contact-button">Reserve</a></li>
  </ul>

  </nav>
</header>


    <div class="container">
        <h1>Thank you for contacting me. I will get back to you as soon as possible!</h1>
        <p class="back">Go back to the <a href="index.html">homepage</a>.</p>
        
    </div>
</body>
</html>

';

?>
