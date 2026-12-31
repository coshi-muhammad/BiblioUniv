<?php
// layout helpers for the student and admin pages
function pageStart(string $title): void
{
  echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <link rel='stylesheet' href='assets/styles/base.css'>
  <link rel='stylesheet' href='assets/styles/contact.css'>
  <link rel='stylesheet' href='assets/styles/panel.css'>
  <title>University Library | $title</title></head><body>";
  require __DIR__ . "/header.php";
  echo "<main class='wrap panel'>";
  $links = ($_SESSION["role"] ?? "") === "Admin"
    ? ["admin" => "Dashboard", "admin_books" => "Books", "admin_categories" => "Categories",
       "admin_students" => "Students", "admin_messages" => "Messages"]
    : ["dashboard" => "Dashboard", "profile" => "My profile"];
  echo "<nav>";
  foreach ($links as $page => $label) echo "<a href='$page.php'>$label</a>";
  echo "</nav>";
  echo "<h1>$title</h1><p id='message' role='status'></p>";
}
function pageEnd(): void
{
  echo "</main>";
  require __DIR__ . "/footer.php";
  echo "<script src='assets/scripts/jquery.js'></script><script src='assets/scripts/actions.js'></script></body></html>";
}
// rows are [css class, cells]; cells must already be escaped
function table(array $headers, array $rows): void
{
  if (!$rows) {
    echo "<p class='empty'>Nothing to show.</p>";
    return;
  }
  echo "<div class='scroll'><table class='list'><tr><th>" . implode("</th><th>", $headers) . "</th></tr>";
  foreach ($rows as [$class, $cells]) echo "<tr class='$class'><td>" . implode("</td><td>", $cells) . "</td></tr>";
  echo "</table></div>";
}
function button(string $action, int $id, string $label, string $question, string $url = "ajax/loans.php"): string
{
  return "<button class='btn' data-url='$url' data-action='$action' data-id='$id' data-confirm='$question'>$label</button>";
}
