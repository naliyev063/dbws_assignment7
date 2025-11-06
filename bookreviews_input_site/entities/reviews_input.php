<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

page_header('Reviews — Create');
?>

<section class="card">
  <h1 style="margin-top:0">Create a Review</h1>

  <form action="reviews_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Book<br>
        <select name="book_id" required>
          <option value="" disabled selected>Choose a book…</option>
          <?php
          $books = $conn->query("SELECT book_id, title FROM books ORDER BY title");
          while ($row = $books->fetch_assoc()) {
            echo "<option value='{$row['book_id']}'>" . htmlspecialchars($row['title']) . "</option>";
          }
          ?>
        </select>
      </label>

      <label>Reviewer (User)<br>
        <select name="user_id" required>
          <option value="" disabled selected>Choose a user…</option>
          <?php
          $users = $conn->query("SELECT user_id, username FROM users ORDER BY username");
          while ($row = $users->fetch_assoc()) {
            echo "<option value='{$row['user_id']}'>" . htmlspecialchars($row['username']) . "</option>";
          }
          ?>
        </select>
      </label>

      <label>Rating (1–5)<br>
        <input type="number" name="rating" min="1" max="5" required>
      </label>

      <label>Comment<br>
        <textarea name="comment" rows="3"></textarea>
      </label>

      <button class="btn" type="submit">Submit Review</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
