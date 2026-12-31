<?php
require_once "shared/auth.php";
$book_list = queryMulti(
  "SELECT id,title,author,cover FROM Books ORDER BY date_added DESC, id DESC LIMIT 6;",
  []
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/home.css">
  <title>University Library | Home</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap">
    <div class="top">
      <section class="intro" id="about">
        <h1>Welcome to the University Library</h1>
        <p>The library supports students, teachers and researchers with books, journals and digital resources across the sciences, engineering, humanities and social sciences.</p>
        <p>Come in to borrow books, study in our quiet reading rooms, use the computers, or ask a librarian for help with your research.</p>
      </section>

      <section class="hours" id="hours">
        <h2>Opening hours</h2>
        <table>
          <tr>
            <th scope="row">Sunday to Thursday</th>
            <td>08:00 – 18:00</td>
          </tr>
          <tr>
            <th scope="row">Saturday</th>
            <td>09:00 – 13:00</td>
          </tr>
          <tr>
            <th scope="row">Friday</th>
            <td>Closed</td>
          </tr>
        </table>
        <p>Hours may change during holidays and exam periods.</p>
      </section>
    </div>
    <section class="new" id="new-books">
      <h2>Recently added books</h2>
      <ul class="books">
        <?php
        foreach ($book_list as $book) {
          echo "<li><a href='book.php?id=" . (int) $book["id"] . "'>";
          echo "<img class='cover' src='assets/covers/" .
            e($book["cover"]) . "' alt='" . e($book["title"]) . " cover'>";
          echo "<strong>" . e($book["title"]) . "</strong><span>" .
            e($book["author"]) . "</span>";
          echo "</a></li>";
        }
        ?>
      </ul>
    </section>
  </main>
  <?php require "shared/footer.php"; ?>
</body>

</html>
