<?php
require_once "shared/auth.php";
$_SESSION = [];
session_destroy();
header("Location: index.php");
