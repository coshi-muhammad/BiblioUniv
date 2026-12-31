<?php
$links = ["index.php" => "Home", "catalogue.php" => "Catalogue", "contact.php" => "Contact"];
if (isset($_SESSION["role"])) {
  $links[homeFor($_SESSION["role"])] = "My space";
  $links["logout.php"] = "Logout";
} else {
  $links["login.php"] = "Login";
  $links["register.php"] = "Register";
}
?>
<header>
  <div class="wrap">
    <div class="brand">University Library</div>
    <nav>
      <?php foreach ($links as $url => $label) echo "<a href='$url'>$label</a>"; ?>
    </nav>
  </div>
</header>
