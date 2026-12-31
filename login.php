<?php
require_once "shared/auth.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $user = queryOne("SELECT id, password, role, active FROM Users WHERE email = ?", [post("email")]);
  $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

  var_dump(password_verify($password, $user["password"]));

  if (!$user || !password_verify($password, $user["password"])) $error = "Wrong email or password.";
  elseif (!$user["active"]) $error = "This account is deactivated.";
  else {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["role"] = $user["role"];
    header("Location: " . homeFor($user["role"]));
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
  <title>University Library | Login</title>
</head>

<body>
  <?php require "shared/header.php"; ?>
  <main class="wrap">
    <form class="contact-form" method="POST">
      <h2>Log in</h2>
      <?php if (isset($_GET["registered"])) echo "<p class='success'>Account created. You can log in.</p>"; ?>
      <p class="error"><?= e($error) ?></p>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= e(post("email")) ?>" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <button type="submit">Log in</button>
    </form>
  </main>
  <?php require "shared/footer.php"; ?>
</body>

</html>
