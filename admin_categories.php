<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");

$id = (int) ($_GET["id"] ?? 0);
$category = $id ? queryOne("SELECT * FROM Catigories WHERE id = ?", [$id]) : false;
if (!$category) {
  $id = 0;
  $category = ["name" => "", "description" => ""];
}
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $category["name"] = post("name");
  $category["description"] = post("description");
  $values = [$category["name"], $category["description"]];
  if ($values[0] === "" || mb_strlen($values[0]) > 45 || $values[1] === "" || mb_strlen($values[1]) > 500) {
    $error = "Enter a name (45 characters maximum) and a description (500 maximum).";
  } else {
    if ($id) insert("UPDATE Catigories SET name = ?, description = ? WHERE id = ?", [...$values, $id]);
    else insert("INSERT INTO Catigories (name, description) VALUES (?, ?)", $values);
    header("Location: admin_categories.php?saved=1");
    exit;
  }
}
$rows = queryMulti(
  "SELECT c.id, c.name, c.description, COUNT(b.id) AS books FROM Catigories c
   LEFT JOIN Books b ON b.category_id = c.id GROUP BY c.id, c.name, c.description ORDER BY c.name",
  []
);

pageStart("Categories");
if (isset($_GET["saved"])) echo "<p class='success'>Category saved.</p>";
table(["Name", "Description", "Books", ""], array_map(fn($c) => ["", [
  e($c["name"]),
  e($c["description"]),
  $c["books"],
  "<a class='btn' href='admin_categories.php?id={$c["id"]}'>Edit</a>" .
    button("delete_category", $c["id"], "Delete", "Delete this category?", "ajax/delete.php")
]], $rows));
?>
<form class="contact-form" method="POST">
  <h2><?= $id ? "Edit category" : "Add a category" ?></h2>
  <p class="error"><?= e($error) ?></p>
  <label for="name">Name</label>
  <input type="text" id="name" name="name" maxlength="45" value="<?= e($category["name"]) ?>" required>
  <label for="description">Description</label>
  <textarea id="description" name="description" maxlength="500" required><?= e($category["description"]) ?></textarea>
  <button type="submit">Save category</button>
</form>
<?php pageEnd(); ?>
