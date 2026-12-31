<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");
$books = queryMulti(
  "SELECT b.id, b.title, b.author, b.available_count, b.total_count, c.name AS category
   FROM Books b JOIN Catigories c ON c.id = b.category_id ORDER BY b.title",
  []
);

pageStart("Books");
if (isset($_GET["saved"])) echo "<p class='success'>Book saved.</p>";
echo "<p><a class='btn' href='admin_book_form.php'>Add a book</a></p>";
table(["Title", "Author", "Category", "Available", ""], array_map(fn($b) => ["", [
  e($b["title"]),
  e($b["author"]),
  e($b["category"]),
  "{$b["available_count"]} of {$b["total_count"]}",
  "<a class='btn' href='admin_book_form.php?id={$b["id"]}'>Edit</a>" .
    button("delete_book", $b["id"], "Delete", "Delete this book?", "ajax/delete.php")
]], $books));
pageEnd();
