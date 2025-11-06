<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Books — Result');

$title = trim($_POST['title'] ?? '');
$isbn  = trim($_POST['isbn13'] ?? '');
$year  = $_POST['published_year'] === '' ? null : intval($_POST['published_year']);
$genre = $_POST['genre_id'] === '' ? null : intval($_POST['genre_id']);

if ($title === ''){
  echo '<section class="card"><h2>Title is required</h2><a class="btn" href="books_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO books (title, isbn13, published_year, genre_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssii", $title, $isbn, $year, $genre);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Book created</h2><p class="tag">ID: '.h($stmt->insert_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
