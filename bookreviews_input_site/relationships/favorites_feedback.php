<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Favorites — Result');

$user_id = intval($_POST['user_id'] ?? 0);
$book_id = intval($_POST['book_id'] ?? 0);

if ($user_id<=0 || $book_id<=0){
  echo '<section class="card"><h2>Invalid selection</h2><a class="btn" href="favorites_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO favorites (user_id, book_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $book_id);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Favorite created</h2><p class="tag">User '.h($user_id).' ↔ Book '.h($book_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
