<?php
require __DIR__ . '/includes/layout.php';
page_header('Sign In — BookReviews');
?>

<section class="card" style="max-width:500px; margin:auto; margin-top:2rem;">
  <h1 style="text-align:center;">Sign In</h1>
  <form action="signin_process.php" method="post" class="grid" style="grid-template-columns:1fr; gap:1rem;">
    <label>Username<br>
      <input type="text" name="username" required>
    </label>

    <label>Password<br>
      <input type="password" name="password" required>
    </label>

    <button class="btn" type="submit" style="width:100%;">Sign In</button>
  </form>
  <p class="tag" style="text-align:center; margin-top:1rem;">Don’t have an account? <a href="#">Register</a></p>
</section>

<?php page_footer(); ?>
