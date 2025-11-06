<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Authors — Result');
$user_id = intval($_POST['user_id'] ?? 0);
$pen_name = trim($_POST['pen_name'] ?? '');
if ($user_id <= 0){
  echo '<section class="card"><h2>Invalid selection</h2><a class="btn" href="authors_input.php">Back</a></section>';
  page_footer(); exit;
}
$stmt = $conn->prepare("INSERT INTO authors (user_id, pen_name) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $pen_name);
echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Author role added</h2><p class="tag">User ID: '.h($user_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
