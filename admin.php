<?php
require_once "shared/auth.php";
requireRole("Admin");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/contact.css">
  <title>University Library | Admin dashboard</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap">
    <h1>Admin dashboard</h1>
  </main>
  <?php require "shared/footer.php"; ?>
</body>

</html>
