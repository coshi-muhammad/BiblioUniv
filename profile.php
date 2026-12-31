<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Student");

$uid = $_SESSION["user_id"];
$user = queryOne("SELECT first_name, last_name, `group`, ins_id, email, password FROM Users WHERE id = ?", [$uid]);
$fields = ["last_name" => "Last name", "first_name" => "First name", "group" => "Group", "email" => "Email"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && post("form") === "info") {
  foreach ($fields as $name => $label) {
    $user[$name] = post($name);
    if ($user[$name] === "" || mb_strlen($user[$name]) > 45) $errors[] = "$label is required (45 characters maximum).";
  }
  if (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
  elseif (queryOne("SELECT id FROM Users WHERE email = ? AND id <> ?", [$user["email"], $uid])) $errors[] = "This email is already in use.";
  if (!$errors) {
    insert(
      "UPDATE Users SET last_name = ?, first_name = ?, `group` = ?, email = ? WHERE id = ?",
      [$user["last_name"], $user["first_name"], $user["group"], $user["email"], $uid]
    );
    header("Location: profile.php?saved=1");
    exit;
  }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
  // passwords are read untrimmed, as at registration
  [$old, $new, $confirm] = array_map(fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : "", ["old", "new", "confirm"]);
  if (!password_verify($old, $user["password"])) $errors[] = "Your current password is wrong.";
  elseif (strlen($new) < 8) $errors[] = "Use at least 8 characters.";
  elseif ($new !== $confirm) $errors[] = "The new passwords do not match.";
  else {
    insert("UPDATE Users SET password = ? WHERE id = ?", [password_hash($new, PASSWORD_DEFAULT), $uid]);
    session_regenerate_id(true);
    header("Location: profile.php?saved=1");
    exit;
  }
}

pageStart("My profile");
if (isset($_GET["saved"])) echo "<p class='success'>Changes saved.</p>";
foreach ($errors as $error) echo "<p class='error'>" . e($error) . "</p>";
?>
<form class="contact-form" method="POST">
  <h2>Personal information</h2>
  <input type="hidden" name="form" value="info">
  <p>Student ID: <?= e($user["ins_id"]) ?></p>
  <?php foreach ($fields as $name => $label): ?>
    <label for="<?= $name ?>"><?= $label ?></label>
    <input type="<?= $name === "email" ? "email" : "text" ?>" id="<?= $name ?>" name="<?= $name ?>" maxlength="45" value="<?= e($user[$name]) ?>" required>
  <?php endforeach; ?>
  <button type="submit">Save changes</button>
</form>
<form class="contact-form" method="POST">
  <h2>Change password</h2>
  <label for="old">Current password</label>
  <input type="password" id="old" name="old" required>
  <label for="new">New password</label>
  <input type="password" id="new" name="new" minlength="8" required>
  <label for="confirm">Confirm new password</label>
  <input type="password" id="confirm" name="confirm" required>
  <button type="submit">Change password</button>
</form>
<?php pageEnd(); ?>
