<?php
require_once "shared/auth.php";
$book = queryOne(
  "SELECT b.*, c.name AS category FROM Books b JOIN Catigories c ON c.id = b.category_id WHERE b.id = ?",
  [(int) ($_GET["id"] ?? 0)]
);
if (!$book) http_response_code(404);
$back = is_string($_GET["back"] ?? null) ? $_GET["back"] : "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/catalogue.css">
  <link rel="stylesheet" href="assets/styles/panel.css">
  <title>University Library | <?= e($book ? $book["title"] : "Book not found") ?></title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap catalogue">
    <a class="back" href="catalogue.php?<?= e($back) ?>">Back to the catalogue</a>
    <?php if (!$book): ?>
      <h1>Book not found</h1>
    <?php else: ?>
      <article class="book-detail">
        <?php if ($book["cover"]): ?>
          <img src="assets/covers/<?= e($book["cover"]) ?>" alt="<?= e($book["title"]) ?> cover">
        <?php else: ?>
          <div class="no-cover">No cover</div>
        <?php endif; ?>
        <div>
          <h1><?= e($book["title"]) ?></h1>
          <p class="status <?= $book["available_count"] > 0 ? "success" : "error" ?>">
            <?= $book["available_count"] > 0 ? "Available" : "Unavailable" ?>
          </p>
          <dl>
            <dt>Author</dt>
            <dd><?= e($book["author"]) ?></dd>
            <dt>Publisher</dt>
            <dd><?= e($book["editor"] ?: "Unknown") ?></dd>
            <dt>Year</dt>
            <dd><?= e((string) $book["release_year"]) ?></dd>
            <dt>ISBN</dt>
            <dd><?= e($book["isbn"]) ?></dd>
            <dt>Category</dt>
            <dd><?= e($book["category"]) ?></dd>
            <dt>Copies available</dt>
            <dd><?= (int) $book["available_count"] ?> of <?= (int) $book["total_count"] ?></dd>
          </dl>
          <h2>Summary</h2>
          <p><?= e($book["summary"]) ?></p>
          <?php if (($_SESSION["role"] ?? "") === "Student" && $book["available_count"] > 0): ?>
            <button class="btn" data-action="reserve" data-id="<?= (int) $book["id"] ?>" data-confirm="Reserve this book?">Reserve this book</button>
          <?php elseif (!isset($_SESSION["role"])): ?>
            <p><a class="back" href="login.php">Log in</a> to reserve this book.</p>
          <?php endif; ?>
          <p id="message" role="status"></p>
        </div>
      </article>
      <?php require "shared/reviews.php"; ?>
    <?php endif; ?>
  </main>
  <?php require "shared/footer.php"; ?>
  <script src="assets/scripts/jquery.js"></script>
  <script src="assets/scripts/actions.js"></script>
  <script src="assets/scripts/reviews.js"></script>
</body>

</html>
