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

$totals = queryOne("SELECT (SELECT COUNT(*) FROM Books) AS books,
  (SELECT COUNT(*) FROM Users WHERE role = 'Student') AS students", []);
$byCategory = queryMulti(
  "SELECT c.name, COUNT(l.id) AS n FROM Catigories c LEFT JOIN Books b ON b.category_id = c.id
   LEFT JOIN Loans l ON l.book_id = b.id GROUP BY c.id, c.name ORDER BY c.name",
  []
);

pageStart("Dashboard");
$stats = [
  "Books" => $totals["books"],
  "Students" => $totals["students"],
  "Current loans" => count($loans),
  "Overdue loans" => count(array_filter($loans, fn($l) => $l["late"])),
  "Pending reservations" => count($pending)
];
echo "<ul class='stats'>";
foreach ($stats as $label => $n) echo "<li><strong>$n</strong>$label</li>";
echo "</ul>";

echo "<h2>Loans by category</h2>";
$data = json_encode([
  "labels" => array_column($byCategory, "name"),
  "values" => array_column($byCategory, "n")
]);
echo "<div class='chart'><canvas id='loans-chart' data-chart='" . e($data) . "'></canvas></div>";
echo "<script src='assets/scripts/chart.js'></script><script src='assets/scripts/jquery.js'></script>
<script src='assets/scripts/dashboard.js'></script>";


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
