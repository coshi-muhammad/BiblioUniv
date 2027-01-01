<?php
require_once __DIR__ . "/config.php";
$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS)
$pdo->exec("UPDATE Loans SET status = 'Overdue' WHERE status = 'Ongoing' AND due_date < CURDATE()");
function queryMulti(string $query_string, mixed $paramaters): array
{
  global $pdo;
  $statment = $pdo->prepare($query_string);
  $statment->execute($paramaters);
  return $statment->fetchAll();
}
function queryOne(string $query_string, mixed $paramaters): mixed
{
  global $pdo;
  $statment = $pdo->prepare($query_string);
  $statment->execute($paramaters);
  return $statment->fetch();
}
function insert(string $query_string, mixed $paramaters)
{
  global $pdo;
  $statment = $pdo->prepare($query_string);
  $statment->execute($paramaters);
}
