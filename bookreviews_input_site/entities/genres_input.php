<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';

page_header('Genres — Create');
?>

<section class="card">
  <h1 style="margin-top:0">Create a New Genre</h1>

  <form action="genres_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Genre Name<br>
        <input type="text" name="name" required>
      </label>

      <button class="btn" type="submit">Add Genre</button>
    </div>
  </form>
</section>

<?php page_footer(); ?>
