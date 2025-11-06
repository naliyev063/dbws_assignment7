<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

page_header('Notifications — Create');
?>

<section class="card">
  <h1 style="margin-top:0">Create Notification</h1>

  <form action="notifications_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Message<br>
        <input type="text" name="message" required>
      </label>

      <label>Recipient (User)<br>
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

      <button class="btn" type="submit">Send Notification</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
