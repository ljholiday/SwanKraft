<?php
if($_POST["message"]) {
mail("lonn@ljholiday.com", "Here is the subject line",
$_POST["insert your message here"]. "From: an@email.address");
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SwanKraft: Introducing the Swan Dinghy</title>
<link rel="stylesheet" href="style.css"> </head>
<body>
<header>
  <h1>Unfurl Your Dreams: Introducing the Swan Dinghy</h1>
  </header>
<main>
  <section class="hero">
    <img src="img/swan-dinghy.jpg" alt="Swan Dinghy image" style="width:20%; margin-top:2%;">
    <p>Glide across the water in timeless elegance...</p>
    <!-- <a href="#">Learn More</a> -->
  </section>



<!-- Useful sample code here https://www.programiz.com/html/form -->
<!-- look at the drafts/test index file -->

  <section class="form">

<form method="post" action="form.php">

    <label class="label" for="firstname">First name: </label>
    <p><input class="input" type="text" name="name" value="Your name"></p>

    <p>Email</p>
    <textarea name="message"></textarea>

    <input class="input" type="submit">

</form>

  </section>





<section class="form">


  <form method="post" action="form.php">

    <label class="label" for="firstname">First name: </label>
    <input class="input" type="text" name="firstname"  required>
    <br>
    <label class="label" for="lastname">Last name: </label>
    <input class="input" type="text" name="lastname"  required>
    <br>
    <label class="label" for="email">email: </label>
    <input class="input" type="email" name="email"  required>


    <input class="input" type="submit"></form>

  </form>

</section>








  <section class="features">
    <h2>Unmatched Charm & Effortless Cruising</h2>
    <ul>
      <li>Victorian-inspired design turns heads</li>
      <li>Lightweight & easy to maneuver</li>
      <li>Spacious comfort for up to 3 adults</li>
      <li>Handcrafted with premium materials</li>
      <li>Built-in storage compartments</li>
    </ul>
  </section>
  <section class="benefits">
    <h2>More Than Just a Dinghy, It's a Statement</h2>
    <p>Imagine...</p>
    <ul>
      <li>Picnics in secluded coves</li>
      <li>Exploring hidden harbors in style</li>
      <li>Adding sophistication to your yacht excursions</li>
    </ul>
  </section>
  <section class="offer">
    <h2>Limited Early Bird Offer:</h2>
    <p>Secure your Swan Dinghy & receive a free picnic basket! ($150 value)</p>
    <a href="https://swankraft.com/form.php">Reserve Now</a>
  </section>
  <section class="testimonials">
    <h2>What People Are Saying</h2>
    </section>
  <section class="call-to-action">
    <h2>Don't Miss Out!</h2>
    <a href="https://swankraft.com/form.php">Reserve Your Swan Dinghy Today!</a>
  </section>
</main>
<footer>
  </footer>
</body>
</html>

