<?php
// --- Debug mode for testing ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_debug.log');

// --- Include database and layout ---
require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

// --- Helper function for dropdown options ---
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

// --- Page header ---
page_header('Favorites — Link');
?>

<section class="card">
  <h1 style="margin-top:0">Link User ? Book</h1>
  <form action="favorites_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>User<br>
        <select name="user_id" required>
          <option value="" disabled selected>Choose a user…</option>
          <?php options_from_query($conn, "SELECT user_id, username FROM users ORDER BY username", "user_id", ["username"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=users&target=user_id" target="_blank">?? Open user picker</a><br><br>

      <label>Book<br>
        <select name="book_id" required>
          <option value="" disabled selected>Choose a book…</option>
          <?php options_from_query($conn, "SELECT book_id, title FROM books ORDER BY title", "book_id", ["title"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=books&target=book_id" target="_blank">?? Open book picker</a><br><br>

      <button class="btn" type="submit">Create Link</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
