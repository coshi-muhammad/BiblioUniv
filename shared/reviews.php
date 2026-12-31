<?php
// included by book.php, which provides $book
$reviews = queryMulti(
  "SELECT r.user_id, r.rating, r.comment, r.date_posted, u.first_name FROM Reviews r
   JOIN Users u ON u.id = r.user_id WHERE r.book_id = ? ORDER BY r.date_posted DESC, r.id DESC",
  [$book["id"]]
);
$mine = null;
foreach ($reviews as $r) if ($r["user_id"] == ($_SESSION["user_id"] ?? 0)) $mine = $r;
$average = $reviews ? array_sum(array_column($reviews, "rating")) / count($reviews) : 0;
?>
<section class="reviews">
  <h2>Reviews</h2>
  <p><?= $reviews ? number_format($average, 1) . " out of 5 (" . count($reviews) . " in total)" : "No reviews yet." ?></p>

  <?php if (($_SESSION["role"] ?? "") === "Student"): ?>
    <form id="review-form">
      <input type="hidden" name="book_id" value="<?= (int) $book["id"] ?>">
      <fieldset>
        <legend>Your rating</legend>
        <div class="stars">
          <?php for ($n = 5; $n >= 1; $n--): ?>
            <input type="radio" name="rating" id="star<?= $n ?>" value="<?= $n ?>" aria-label="<?= $n ?> out of 5" <?= ($mine["rating"] ?? 0) == $n ? "checked" : "" ?> required>
            <label for="star<?= $n ?>">★</label>
          <?php endfor; ?>
        </div>
      </fieldset>
      <label for="comment">Comment (optional)</label>
      <textarea id="comment" name="comment" maxlength="500"><?= e($mine["comment"] ?? "") ?></textarea>
      <button class="btn">Save review</button>
      <p id="review-status" role="status"></p>
    </form>
  <?php endif; ?>

  <?php foreach ($reviews as $r): ?>
    <div class="review">
      <strong><?= e($r["first_name"]) ?></strong>
      <span class="rating" aria-label="<?= (int) $r["rating"] ?> out of 5"><?= str_repeat("★", $r["rating"]) . str_repeat("☆", 5 - $r["rating"]) ?></span>
      <span class="muted"><?= e($r["date_posted"]) ?></span>
      <p><?= nl2br(e($r["comment"])) ?></p>
    </div>
  <?php endforeach; ?>
</section>
