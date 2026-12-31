<?php
require_once "shared/auth.php";
$fields = [
  "last_name" => "Last name",
  "first_name" => "First name",
  "ins_id" => "Student ID number",
  "group" => "Group",
  "email" => "Email",
  "password" => "Password",
  "confirm" => "Confirm password"
];
$old = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  foreach ($fields as $name => $label) {
    $old[$name] = post($name);
    if ($old[$name] === "") $errors[$name] = "This field is required.";
    elseif (mb_strlen($old[$name]) > 45) $errors[$name] = "45 characters maximum.";
  }
  $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
  $confirm = is_string($_POST["confirm"] ?? null) ? $_POST["confirm"] : "";
  if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) $errors["email"] = "Enter a valid email address.";
  if (strlen($password) < 8) $errors["password"] = "Use at least 8 characters.";
  if ($password !== $confirm) $errors["confirm"] = "Passwords do not match.";
  if (queryOne("SELECT id FROM Users WHERE email = ?", [$old["email"]])) $errors["email"] = "Already in use.";
  if (queryOne("SELECT id FROM Users WHERE ins_id = ?", [$old["ins_id"]])) $errors["ins_id"] = "Already in use.";

  if (!$errors) {
    insert(
      "INSERT INTO Users (first_name, last_name, `group`, ins_id, email, password, role, active, ins_date)
       VALUES (?, ?, ?, ?, ?, ?, 'Student', 1, CURDATE())",
      [
        $old["first_name"],
        $old["last_name"],
        $old["group"],
        $old["ins_id"],
        $old["email"],
        password_hash($password, PASSWORD_DEFAULT)
      ]
    );
    header("Location: login.php?registered=1");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/styles/base.css">
  <link rel="stylesheet" href="assets/styles/contact.css">
  <title>University Library | Register</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap">
    <form class="contact-form" id="register-form" method="POST" novalidate>
      <h2>Create a student account</h2>
      <?php foreach ($fields as $name => $label):
        $secret = $name === "password" || $name === "confirm";
        $type = $secret ? "password" : ($name === "email" ? "email" : "text"); ?>
        <label for="<?= $name ?>"><?= $label ?></label>
        <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= $secret ? "" : e($old[$name] ?? "") ?>" required>
        <small class="error" id="<?= $name ?>-error"><?= e($errors[$name] ?? "") ?></small>
      <?php endforeach; ?>
      <button type="submit">Register</button>
    </form>
  </main>
  <?php require "shared/footer.php"; ?>
  <script src="assets/scripts/jquery.js"></script>
  <script src="assets/scripts/register.js"></script>
</body>

</html>
