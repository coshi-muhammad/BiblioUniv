<?php
require_once "shared/auth.php";
$categories = queryMulti("SELECT id, name FROM Catigories ORDER BY name", []);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/catalogue.css">
  <title>University Library | Catalogue</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap catalogue">
    <h1>Catalogue</h1>
    <form class="filters" id="filters" role="search">
      <label>Search
        <input type="search" name="q" placeholder="Title, author or ISBN">
      </label>
      <label>Category
        <select name="category">
          <option value="">All categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c["id"] ?>"><?= e($c["name"]) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Availability
        <select name="availability">
          <option value="">All books</option>
          <option value="available">Available</option>
          <option value="unavailable">Unavailable</option>
        </select>
      </label>
    </form>
    <p id="count" role="status"></p>
    <ul class="cards" id="results"></ul>
    <nav class="pagination" id="pagination" aria-label="Pages"></nav>
  </main>
  <?php require "shared/footer.php"; ?>
  <script src="assets/scripts/jquery.js"></script>
  <script src="assets/scripts/catalogue.js"></script>
</body>

</html>
