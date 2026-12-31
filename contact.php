<?php require_once "shared/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/contact.css">
  <title>University Library | Contact</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap">
    <form class="contact-form" id="contact-form">
      <h2>Contact us</h2>
      <label for="name">Name</label>
      <input type="text" id="name" name="name" maxlength="45" required>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" maxlength="45" placeholder="adam@example.com" required>
      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject" maxlength="45" required>
      <label for="message">Message</label>
      <textarea id="message" name="message" maxlength="500" required></textarea>
      <p id="status" role="status"></p>
      <button type="submit">Send message</button>
    </form>
  </main>
  <?php require "shared/footer.php"; ?>
  <script src="assets/scripts/jquery.js"></script>
  <script src="assets/scripts/contact.js"></script>
</body>

</html>
