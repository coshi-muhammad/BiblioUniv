<?php
require_once __DIR__ . "/../shared/auth.php";
header("Content-Type: application/json");

function reply(int $code, string $message): void
{
  http_response_code($code);
  echo json_encode(["message" => $message]);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") reply(405, "Method not allowed.");
$user = isset($_SESSION["user_id"])
  ? queryOne("SELECT id, role, active FROM Users WHERE id = ?", [$_SESSION["user_id"]])
  : false;
if (!$user || !$user["active"] || $user["role"] !== "Student") reply(403, "Log in as a student to leave a review.");

$book = (int) post("book_id");
$rating = (int) post("rating");
$comment = str_replace("\r\n", "\n", post("comment"));
if ($rating < 1 || $rating > 5) reply(422, "Choose between 1 and 5 stars.");
if (mb_strlen($comment) > 500) reply(422, "Keep the comment to 500 characters.");
if (!queryOne("SELECT id FROM Books WHERE id = ?", [$book])) reply(404, "Book not found.");

// one review per student and book: saving again replaces it
insert(
  "INSERT INTO Reviews (user_id, book_id, rating, comment, date_posted) VALUES (?, ?, ?, ?, CURDATE())
   ON DUPLICATE KEY UPDATE rating = ?, comment = ?, date_posted = CURDATE()",
  [$user["id"], $book, $rating, $comment, $rating, $comment]
);
reply(200, "Review saved.");
