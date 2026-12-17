<?php
require_once "shared/db.php";
$book_list = queryMulti(
  "SELECT title,author,cover FROM Books ORDER BY date_added DESC LIMIT 6;",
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
  <main>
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
          echo "<li>";
          echo "<img class='cover' src='assets/covers/" .
            $book["cover"] . "' alt='" . $book["title"] . " cover'>";
          echo "<strong>" . $book["title"] . "</strong><span>" .
            $book["author"] . "</span>";
          echo "</li>";
        }
        ?>
      </ul>
    </section>
  </main>
  <?php require "shared/footer.php"; ?>
</body>

</html>
