<?php
require_once __DIR__ . "/../shared/auth.php";
header("Content-Type: application/json");

$field = $_GET["field"] ?? "";
if (!in_array($field, ["email", "ins_id"], true)) {
  http_response_code(400);
  echo json_encode(["message" => "Invalid field."]);
  exit;
}
$value = is_string($_GET["value"] ?? null) ? trim($_GET["value"]) : "";
$found = queryOne("SELECT id FROM Users WHERE $field = ?", [$value]);
echo json_encode(["available" => !$found]);
