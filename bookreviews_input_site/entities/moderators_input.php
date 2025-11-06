<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

page_header('Moderators — Add Role');
?>

<section class="card">
  <h1 style="margin-top:0">Add Moderator Role</h1>

  <form action="moderators_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>User<br>
        <select name="user_id" required>
          <option value="" disabled selected>Choose a user…</option>
          <?php
          $result = $conn->query("SELECT user_id, username FROM users ORDER BY username");
          while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['user_id']}'>" . htmlspecialchars($row['username']) . "</option>";
          }
          ?>
        </select>
      </label>

      <button class="btn" type="submit">Add Moderator Role</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
