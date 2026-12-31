<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");
$student = "CONCAT(u.first_name, ' ', u.last_name, ' (', u.ins_id, ')') AS student";

$pending = queryMulti(
  "SELECT r.id, r.reservation_date, b.title, b.available_count, $student FROM Reservations r
   JOIN Books b ON b.id = r.book_id JOIN Users u ON u.id = r.user_id
   WHERE r.status = 'Waiting' ORDER BY r.id",
  []
);
$loans = queryMulti(
  "SELECT l.id, l.due_date, l.due_date < CURDATE() AS late, b.title, $student FROM Loans l
   JOIN Books b ON b.id = l.book_id JOIN Users u ON u.id = l.user_id
   WHERE l.return_date IS NULL ORDER BY l.due_date",
  []
);
$loanRow = fn($l) => [
  $l["late"] ? "late" : "",
  [e($l["student"]), e($l["title"]), $l["due_date"], button("return", $l["id"], "Record return", "Record this return?")]
];

pageStart("Loan desk");
echo "<h2>Pending reservations</h2>";
table(["Student", "Book", "Date", "Copies", ""], array_map(fn($r) =>
["", [
  e($r["student"]),
  e($r["title"]),
  $r["reservation_date"],
  $r["available_count"],
  button("approve", $r["id"], "Approve", "Approve this reservation?") .
    button("reject", $r["id"], "Reject", "Reject this reservation?")
]], $pending));

echo "<h2>Overdue loans</h2>";
table(["Student", "Book", "Due", ""], array_map($loanRow, array_filter($loans, fn($l) => $l["late"])));
echo "<h2>All current loans</h2>";
table(["Student", "Book", "Due", ""], array_map($loanRow, $loans));
pageEnd();
