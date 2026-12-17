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
  <form class="contact-form" action="message.php" method="POST">
    <label>Name:</label>
    <input type="text" id="name">
    <label>Email:</label>
    <input type="email" id="email" placeholder="adam@example.com">
    <label>Subject:</label>
    <input type="text" id="subject">
    <label>Message:</label>
    <textarea id="message"></textarea>
  </form>
  <?php require "shared/footer.php"; ?>
</body>

</html>
