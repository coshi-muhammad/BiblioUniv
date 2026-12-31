<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");

$id = (int) ($_GET["id"] ?? 0);
$book = $id ? queryOne("SELECT * FROM Books WHERE id = ?", [$id]) : [];
if ($book === false) {
  header("Location: admin_books.php");
  exit;
}
$categories = queryMulti("SELECT id, name FROM Catigories ORDER BY name", []);
// name => [label, max length, input type]
$fields = [
  "title" => ["Title", 150, "text"],
  "author" => ["Author", 100, "text"],
  "editor" => ["Publisher", 45, "text"],
  "release_year" => ["Year", 4, "number"],
  "isbn" => ["ISBN", 17, "text"],
  "total_count" => ["Total copies", 3, "number"]
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  foreach (array_merge(array_keys($fields), ["summary", "category_id"]) as $name) $book[$name] = post($name);
  foreach ($fields as $name => [$label, $max]) {
    if ($name !== "editor" && $book[$name] === "") $errors[] = "$label is required.";
    elseif (mb_strlen($book[$name]) > $max) $errors[] = "$label: $max characters maximum.";
  }
  if ($book["summary"] === "" || mb_strlen($book["summary"]) > 500) $errors[] = "Enter a summary of 500 characters or fewer.";

  $book["isbn"] = strtoupper(str_replace(["-", " "], "", $book["isbn"]));
  if (!preg_match('/^(\d{9}[\dX]|\d{13})$/', $book["isbn"])) $errors[] = "The ISBN must have 10 or 13 characters.";
  elseif (queryOne("SELECT id FROM Books WHERE isbn = ? AND id <> ?", [$book["isbn"], $id])) $errors[] = "Another book has this ISBN.";

  $year = filter_var($book["release_year"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => (int) date("Y")]]);
  if ($year === false) $errors[] = "Enter a valid year.";
  $total = filter_var($book["total_count"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 999]]);
  $onLoan = (int) queryOne("SELECT COUNT(*) AS n FROM Loans WHERE book_id = ? AND return_date IS NULL", [$id])["n"];
  if ($total === false) $errors[] = "Total copies must be between 0 and 999.";
  elseif ($total < $onLoan) $errors[] = "$onLoan copies are on loan, so the total cannot be lower.";
  if (!in_array($book["category_id"], array_column($categories, "id"))) $errors[] = "Choose a category.";

  // cover: the extension comes from the file's real type, never from its name
  $oldCover = $book["cover"] ?? null;
  $file = $_FILES["cover"] ?? null;
  $newCover = null;
  if ($file && $file["error"] !== UPLOAD_ERR_NO_FILE) {
    $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png"];
    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
      $errors[] = "The cover could not be uploaded. It must be 2 MB or smaller.";
    } else {
      $info = getimagesize($file["tmp_name"]);
      if (!$info || !isset($types[$info[2]])) $errors[] = "The cover must be a JPG or PNG image.";
      else $newCover = bin2hex(random_bytes(8)) . "." . $types[$info[2]];
    }
  }
  if (!$errors && $newCover && !move_uploaded_file($file["tmp_name"], __DIR__ . "/assets/covers/$newCover"))
    $errors[] = "The cover could not be saved. Check that assets/covers is writable.";

  if (!$errors) {
    $values = [
      $book["title"],
      $book["author"],
      $book["editor"],
      $year,
      $book["isbn"],
      $book["summary"],
      $book["category_id"],
      $newCover ?? $oldCover,
      $total,
      $total - $onLoan
    ];
    if ($id) {
      insert("UPDATE Books SET title = ?, author = ?, editor = ?, release_year = ?, isbn = ?, summary = ?,
        category_id = ?, cover = ?, total_count = ?, available_count = ? WHERE id = ?", [...$values, $id]);
    } else {
      insert("INSERT INTO Books (title, author, editor, release_year, isbn, summary, category_id, cover,
        total_count, available_count, date_added) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())", $values);
    }
    if ($newCover && $oldCover && is_file(__DIR__ . "/assets/covers/" . basename($oldCover)))
      unlink(__DIR__ . "/assets/covers/" . basename($oldCover));
    header("Location: admin_books.php?saved=1");
    exit;
  }
}

pageStart($id ? "Edit book" : "Add a book");
foreach ($errors as $error) echo "<p class='error'>" . e($error) . "</p>";
?>
<form class="contact-form" method="POST" enctype="multipart/form-data">
  <?php foreach ($fields as $name => [$label, $max, $type]): ?>
    <label for="<?= $name ?>"><?= $label ?></label>
    <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" maxlength="<?= $max ?>"
      value="<?= e((string) ($book[$name] ?? "")) ?>" <?= $name === "editor" ? "" : "required" ?>>
  <?php endforeach; ?>
  <label for="category_id">Category</label>
  <select id="category_id" name="category_id" required>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c["id"] ?>" <?= $c["id"] == ($book["category_id"] ?? "") ? "selected" : "" ?>><?= e($c["name"]) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="summary">Summary</label>
  <textarea id="summary" name="summary" maxlength="500" required><?= e($book["summary"] ?? "") ?></textarea>
  <label for="cover">Cover (JPG or PNG, 2 MB maximum)</label>
  <input type="file" id="cover" name="cover" accept="image/jpeg,image/png">
  <button type="submit">Save book</button>
</form>
<?php pageEnd(); ?>
