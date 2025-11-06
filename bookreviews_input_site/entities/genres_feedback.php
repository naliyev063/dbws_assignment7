<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Genres — Result');

$name = trim($_POST['name'] ?? '');
if ($name === ''){
  echo '<section class="card"><h2>Name is required</h2><a class="btn" href="genres_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
$stmt->bind_param("s", $name);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Genre created</h2><p class="tag">ID: '.h($stmt->insert_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
