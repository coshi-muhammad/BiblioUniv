<?php
require_once __DIR__ . "/../shared/auth.php";
header("Content-Type: application/json");

function get(string $name): string
{
  return is_string($_GET[$name] ?? null) ? trim($_GET[$name]) : "";
}

$where = [];
$params = [];
$q = get("q");
if ($q !== "") {
  $like = "%" . addcslashes($q, "%_\\") . "%";
  $where[] = "(b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
  array_push($params, $like, $like, str_replace("-", "", $like));
}
if ((int) get("category") > 0) {
  $where[] = "b.category_id = ?";
  $params[] = (int) get("category");
}
if (get("availability") === "available") $where[] = "b.available_count > 0";
if (get("availability") === "unavailable") $where[] = "b.available_count = 0";
$filter = $where ? "WHERE " . implode(" AND ", $where) : "";

$perPage = 9;
$total = (int) queryOne("SELECT COUNT(*) AS n FROM Books b $filter", $params)["n"];
$pages = max(1, (int) ceil($total / $perPage));
$page = min(max(1, (int) get("page")), $pages);
$offset = ($page - 1) * $perPage;

$books = queryMulti(
  "SELECT b.id, b.title, b.author, b.cover, b.available_count, c.name AS category
   FROM Books b JOIN Catigories c ON c.id = b.category_id
   $filter ORDER BY b.title, b.id LIMIT $perPage OFFSET $offset",
  $params
);
// keep only the named columns
$books = array_map(fn($book) => array_filter($book, "is_string", ARRAY_FILTER_USE_KEY), $books);

echo json_encode(["books" => $books, "total" => $total, "page" => $page, "pages" => $pages]);
