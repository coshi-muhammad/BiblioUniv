<?php
require_once __DIR__ . "/../shared/auth.php";
header("Content-Type: application/json");

function reply(int $code, string $message): void
{
  http_response_code($code);
  echo json_encode(["message" => $message]);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") reply(405, "Method not allowed.");

$data = [post("name"), post("email"), post("subject"), post("message")];
foreach ($data as $i => $value) {
  if ($value === "" || mb_strlen($value) > ($i === 3 ? 500 : 45)) reply(422, "Fill in every field within its length limit.");
}
if (!filter_var($data[1], FILTER_VALIDATE_EMAIL)) reply(422, "Enter a valid email address.");

insert(
  "INSERT INTO Messages (name, email, subject, message, date_sent, `read`) VALUES (?, ?, ?, ?, CURDATE(), 0)",
  $data
);
reply(200, "Your message has been sent.");
