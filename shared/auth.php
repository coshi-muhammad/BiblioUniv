<?php
require_once __DIR__ . "/db.php";
session_start(["cookie_httponly" => true, "cookie_samesite" => "Lax"]);

function e(?string $text): string
{
  return htmlspecialchars($text ?? "", ENT_QUOTES);
}
function post(string $name): string
{
  return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : "";
}
function homeFor(string $role): string
{
  return $role === "Admin" ? "admin.php" : "dashboard.php";
}
function requireRole(string $role): void
{
  $user = isset($_SESSION["user_id"])
    ? queryOne("SELECT role, active FROM Users WHERE id = ?", [$_SESSION["user_id"]])
    : false;
  if (!$user || !$user["active"]) {
    $_SESSION = [];
    header("Location: login.php");
    exit;
  }
  if ($user["role"] !== $role) {
    header("Location: " . homeFor($user["role"]));
    exit;
  }
}
