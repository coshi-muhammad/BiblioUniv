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
  ? queryOne("SELECT role, active FROM Users WHERE id = ?", [$_SESSION["user_id"]])
  : false;
if (!$user || !$user["active"] || $user["role"] !== "Admin") reply(403, "Not allowed.");

$action = post("action");
$id = (int) post("id");
try {
  if ($action === "delete_book") {
    $book = queryOne("SELECT cover FROM Books WHERE id = ?", [$id]);
    if (!$book) reply(404, "Book not found.");
    insert("DELETE FROM Books WHERE id = ?", [$id]);
    $path = __DIR__ . "/../assets/covers/" . basename($book["cover"] ?? "");
    if (is_file($path)) unlink($path);
    reply(200, "Book deleted.");
  }
  if ($action === "delete_category") {
    insert("DELETE FROM Catigories WHERE id = ?", [$id]);
    reply(200, "Category deleted.");
  }
  reply(400, "Unknown action.");
} catch (PDOException $e) {
  if ($e->getCode() !== "23000") throw $e;
  reply(409, $action === "delete_book"
    ? "This book has loan or reservation records. To withdraw it, set its copies to 0 once all are returned."
    : "This category still has books. Move or delete them first.");
}
