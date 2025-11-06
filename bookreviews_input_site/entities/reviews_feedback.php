<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Reviews — Result');

$user_id = intval($_POST['user_id'] ?? 0);
$book_id = intval($_POST['book_id'] ?? 0);
$rating  = intval($_POST['rating'] ?? 0);
$body    = trim($_POST['body'] ?? '');
$kind    = $_POST['review_kind'] ?? 'standard';

$errors = [];
if ($user_id <= 0) $errors[] = "User is required";
if ($book_id <= 0) $errors[] = "Book is required";
if ($rating < 1 || $rating > 5) $errors[] = "Rating must be between 1 and 5";

if ($errors){
  echo '<section class="card"><h2>Could not create review</h2><ul>';
  foreach($errors as $e){ echo '<li>'.h($e).'</li>'; }
  echo '</ul><a class="btn" href="reviews_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO reviews (user_id, book_id, rating, body) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $user_id, $book_id, $rating, $body);

echo '<section class="card">';
if ($stmt->execute()){
  $review_id = $stmt->insert_id;
  if ($kind === 'editorial'){
    $stmt2 = $conn->prepare("INSERT INTO editorial_reviews (review_id, editor_notes) VALUES (?, ?)");
    $notes = '';
    $stmt2->bind_param("is", $review_id, $notes);
    $stmt2->execute();
  } else {
    $stmt2 = $conn->prepare("INSERT INTO standard_reviews (review_id) VALUES (?)");
    $stmt2->bind_param("i", $review_id);
    $stmt2->execute();
  }
  echo '<h2>Review created</h2><p class="tag">ID: '.h($review_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
