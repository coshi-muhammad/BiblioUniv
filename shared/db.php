<?php
$pdo = new PDO('mysql:host=localhost;dbname=BiblioUniv;charset=utf8mb4', 'root', '11 1A 54 02');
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
