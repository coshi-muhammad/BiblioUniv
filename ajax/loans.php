<?php
require_once __DIR__ . "/../shared/auth.php";
header("Content-Type: application/json");

function reply(int $code, string $message): void
{
  http_response_code($code);
  echo json_encode(["message" => $message]);
  exit; // an unfinished transaction is rolled back here
}
function run(string $sql, array $params): int
{
  global $pdo;
  $statement = $pdo->prepare($sql);
  $statement->execute($params);
  return $statement->rowCount();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") reply(405, "Method not allowed.");
$user = isset($_SESSION["user_id"])
  ? queryOne("SELECT id, role, active FROM Users WHERE id = ?", [$_SESSION["user_id"]])
  : false;
if (!$user || !$user["active"]) reply(401, "Log in to continue.");

$action = post("action");
$id = (int) post("id");
$uid = $user["id"];
$roles = ["reserve" => "Student", "cancel" => "Student", "approve" => "Admin", "reject" => "Admin", "return" => "Admin"];
if (($roles[$action] ?? null) !== $user["role"]) reply(403, "Not allowed.");

$pdo->beginTransaction();

if ($action === "reserve") {
  // lock the student so two quick requests cannot both pass the limit
  queryOne("SELECT id FROM Users WHERE id = ? FOR UPDATE", [$uid]);
  if (queryOne("SELECT id FROM Loans WHERE user_id = ? AND return_date IS NULL AND due_date < CURDATE()", [$uid]))
    reply(409, "Return your overdue book before reserving another.");
  $count = queryOne(
    "SELECT (SELECT COUNT(*) FROM Loans WHERE user_id = ? AND return_date IS NULL)
          + (SELECT COUNT(*) FROM Reservations WHERE user_id = ? AND status = 'Waiting') AS n",
    [$uid, $uid]
  );
  if ($count["n"] >= 3) reply(409, "You already have 3 active loans or reservations.");
  if (queryOne(
    "SELECT id FROM Reservations WHERE user_id = ? AND book_id = ? AND status = 'Waiting'
     UNION SELECT id FROM Loans WHERE user_id = ? AND book_id = ? AND return_date IS NULL",
    [$uid, $id, $uid, $id]
  )) reply(409, "You already reserved or borrowed this book.");
  if (!queryOne("SELECT id FROM Books WHERE id = ? AND available_count > 0", [$id]))
    reply(409, "This book is not available.");
  insert("INSERT INTO Reservations (user_id, book_id, reservation_date, status) VALUES (?, ?, CURDATE(), 'Waiting')", [$uid, $id]);
  $message = "Book reserved. A librarian will review your request.";
} elseif ($action === "cancel") {
  if (!run("UPDATE Reservations SET status = 'Canceled' WHERE id = ? AND user_id = ? AND status = 'Waiting'", [$id, $uid]))
    reply(409, "This reservation can no longer be canceled.");
  $message = "Reservation canceled.";
} elseif ($action === "approve") {
  $r = queryOne("SELECT user_id, book_id FROM Reservations WHERE id = ? AND status = 'Waiting' FOR UPDATE", [$id]);
  if (!$r) reply(409, "This reservation is no longer pending.");
  if (!run("UPDATE Books SET available_count = available_count - 1 WHERE id = ? AND available_count > 0", [$r["book_id"]]))
    reply(409, "No copy is available.");
  insert(
    "INSERT INTO Loans (user_id, book_id, loan_date, due_date, status)
     VALUES (?, ?, CURDATE(), CURDATE() + INTERVAL 14 DAY, 'Ongoing')",
    [$r["user_id"], $r["book_id"]]
  );
  run("UPDATE Reservations SET status = 'Valid' WHERE id = ?", [$id]);
  $message = "Reservation approved.";
} elseif ($action === "reject") {
  if (!run("UPDATE Reservations SET status = 'Refused' WHERE id = ? AND status = 'Waiting'", [$id]))
    reply(409, "This reservation is no longer pending.");
  $message = "Reservation rejected.";
} else {
  if (!run("UPDATE Loans SET return_date = CURDATE(), status = 'Returned' WHERE id = ? AND return_date IS NULL", [$id]))
    reply(409, "This loan was already returned.");
  run("UPDATE Books b JOIN Loans l ON l.book_id = b.id SET b.available_count = b.available_count + 1 WHERE l.id = ?", [$id]);
  $message = "Return recorded.";
}

$pdo->commit();
reply(200, $message);
