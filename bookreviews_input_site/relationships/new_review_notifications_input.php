<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_debug.log');

require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

function options_from_query($conn, $sql, $value_col, $label_expr_cols) {
  $res = $conn->query($sql);
  if (!$res) { echo "<option disabled>Error loading options</option>"; return; }
  while ($row = $res->fetch_assoc()) {
    $label_parts = [];
    foreach ($label_expr_cols as $col) { $label_parts[] = $row[$col]; }
    $label = implode(' — ', array_map('htmlspecialchars', $label_parts));
    $value = htmlspecialchars($row[$value_col]);
    echo "<option value='{$value}'>{$label}</option>";
  }
}

page_header('NewReviewNotifications — Link');
?>

<section class="card">
  <h1 style="margin-top:0">Link Notification ? Review</h1>
  <form action="new_review_notifications_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Notification<br>
        <select name="notification_id" required>
          <option value="" disabled selected>Choose a notification…</option>
          <?php options_from_query($conn, "SELECT notification_id, message FROM notifications ORDER BY notification_id DESC", "notification_id", ["message"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=notifications&target=notification_id" target="_blank">?? Open notification picker</a><br><br>

      <label>Review<br>
        <select name="review_id" required>
          <option value="" disabled selected>Choose a review…</option>
          <?php options_from_query($conn, "SELECT review_id, title FROM reviews ORDER BY review_id DESC", "review_id", ["title"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=reviews&target=review_id" target="_blank">?? Open review picker</a><br><br>

      <button class="btn" type="submit">Create Link</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
