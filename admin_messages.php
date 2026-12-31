<?php
require_once "shared/auth.php";
require_once "shared/panel.php";
requireRole("Admin");
$messages = queryMulti("SELECT name, email, subject, message, date_sent, `read` FROM Messages ORDER BY id DESC", []);
insert("UPDATE Messages SET `read` = 1 WHERE `read` = 0", []);

pageStart("Messages");
table(["Date", "From", "Subject", "Message"], array_map(fn($m) => [$m["read"] ? "" : "unread", [
  $m["date_sent"],
  e($m["name"]) . "<br><a href='mailto:" . e($m["email"]) . "'>" . e($m["email"]) . "</a>",
  e($m["subject"]),
  nl2br(e($m["message"]))
]], $messages));
pageEnd();
