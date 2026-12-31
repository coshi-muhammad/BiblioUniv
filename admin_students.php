<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  insert(
    "UPDATE Users SET active = ? WHERE id = ? AND role = 'Student'",
    [post("active") === "1" ? 1 : 0, (int) post("id")]
  );
  header("Location: admin_students.php?" . $_SERVER["QUERY_STRING"]);
  exit;
}
$q = is_string($_GET["q"] ?? null) ? trim($_GET["q"]) : "";
$students = queryMulti(
  "SELECT id, first_name, last_name, `group`, ins_id, email, active FROM Users
   WHERE role = 'Student' AND CONCAT(first_name, ' ', last_name, ' ', ins_id, ' ', email) LIKE ?
   ORDER BY last_name, first_name",
  ["%" . addcslashes($q, "%_\\") . "%"]
);

pageStart("Students");
?>
<form class="search" role="search">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Name, ID or email" aria-label="Search students">
  <button class="btn">Search</button>
</form>
<?php
table(["Name", "ID", "Group", "Email", "Account", ""], array_map(fn($s) => ["", [
  e($s["last_name"] . " " . $s["first_name"]),
  e($s["ins_id"]),
  e($s["group"]),
  e($s["email"]),
  $s["active"] ? "Active" : "Deactivated",
  "<form method='POST'><input type='hidden' name='id' value='{$s["id"]}'>
   <input type='hidden' name='active' value='" . ($s["active"] ? 0 : 1) . "'>
   <button class='btn'>" . ($s["active"] ? "Deactivate" : "Activate") . "</button></form>"
]], $students));
pageEnd();
