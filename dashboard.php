<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Student");
$uid = [$_SESSION["user_id"]];

$current = queryMulti(
  "SELECT b.title, l.loan_date, l.due_date, l.due_date < CURDATE() AS late
   FROM Loans l JOIN Books b ON b.id = l.book_id
   WHERE l.user_id = ? AND l.return_date IS NULL ORDER BY l.due_date",
  $uid
);
$history = queryMulti(
  "SELECT b.title, l.loan_date, l.return_date FROM Loans l JOIN Books b ON b.id = l.book_id
   WHERE l.user_id = ? AND l.return_date IS NOT NULL ORDER BY l.return_date DESC",
  $uid
);
$reservations = queryMulti(
  "SELECT r.id, b.title, r.reservation_date, r.status FROM Reservations r JOIN Books b ON b.id = r.book_id
   WHERE r.user_id = ? ORDER BY r.id DESC",
  $uid
);
$pending = count(array_filter($reservations, fn($r) => $r["status"] === "Waiting"));
$late = count(array_filter($current, fn($l) => $l["late"]));
$labels = ["Waiting" => "Pending", "Valid" => "Approved", "Refused" => "Rejected", "Canceled" => "Canceled"];

pageStart("My space");
if ($late) echo "<p class='error' role='alert'>You have $late overdue book(s). Return them to reserve again.</p>";
echo "<ul class='stats'><li><strong>" . count($current) . "</strong>Current loans</li>
  <li><strong>$pending</strong>Pending reservations</li><li><strong>$late</strong>Overdue</li></ul>";

echo "<h2>My loans</h2>";
table(["Book", "Borrowed", "Due"], array_map(fn($l) =>
[$l["late"] ? "late" : "", [e($l["title"]), $l["loan_date"], $l["due_date"] . ($l["late"] ? " (overdue)" : "")]], $current));

echo "<h2>My reservations</h2>";
table(["Book", "Date", "Status", ""], array_map(fn($r) =>
["", [
  e($r["title"]),
  $r["reservation_date"],
  $labels[$r["status"]],
  $r["status"] === "Waiting" ? button("cancel", $r["id"], "Cancel", "Cancel this reservation?") : ""
]], $reservations));

echo "<h2>Loan history</h2>";
table(["Book", "Borrowed", "Returned"], array_map(fn($l) =>
["", [e($l["title"]), $l["loan_date"], $l["return_date"]]], $history));
pageEnd();
