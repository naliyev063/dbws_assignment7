<?php require __DIR__.'/../includes/layout.php'; page_header('Users — Create'); ?>
<section class="card">
  <h1 style="margin-top:0">Create User</h1>
  <form action="users_feedback.php" method="post" class="grid" style="grid-template-columns:1fr">
    <div class="card">
      <label>Email<br><input type="email" name="email" required></label><br>
      <label>Username<br><input type="text" name="username" maxlength="50" required></label><br>
      <label>Password<br><input type="password" name="password" minlength="6" required></label><br>
      <button class="btn" type="submit">Create</button>
    </div>
  </form>
  <p class="tag">Identifiers are assigned by the server (AUTO_INCREMENT).</p>
</section>
<?php page_footer(); ?>
