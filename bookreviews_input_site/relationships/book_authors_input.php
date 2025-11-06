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
  if (!$res) {
    echo "<option disabled>Error loading options</option>";
    return;
  }
  while ($row = $res->fetch_assoc()) {
    $label_parts = [];
    foreach ($label_expr_cols as $col) {
      $label_parts[] = $row[$col];
    }
    $label = implode(' — ', array_map('htmlspecialchars', $label_parts)); // clean dash
    $value = htmlspecialchars($row[$value_col]);
    echo "<option value='{$value}'>{$label}</option>";
  }
}

// --- Page header ---
page_header('BookAuthors — Link');
?>

<section class="card">
  <h1 style="margin-top:0">Link Book ? Author</h1>
  <form action="book_authors_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Book<br>
        <select name="book_id" required>
          <option value="" disabled selected>Choose a book…</option>
          <?php options_from_query($conn, "SELECT book_id, title FROM books ORDER BY book_id DESC", "book_id", ["title"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=books&target=book_id" target="_blank">?? Open book picker</a><br><br>

      <label>Author<br>
        <select name="author_id" required>
          <option value="" disabled selected>Choose an author…</option>
          <?php options_from_query($conn, "SELECT a.user_id, u.username FROM authors a JOIN users u ON u.user_id=a.user_id ORDER BY u.username", "user_id", ["username"]); ?>
        </select>
      </label>
      <a class="btn" href="/~naliyev/bookreviews_input_site/pickers/picker.php?type=authors&target=author_id" target="_blank">?? Open author picker</a><br><br>

      <button class="btn" type="submit">Create Link</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
