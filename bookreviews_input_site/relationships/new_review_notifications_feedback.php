<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('NewReviewNotifications — Result');

$notification_id = intval($_POST['notification_id'] ?? 0);
$review_id       = intval($_POST['review_id'] ?? 0);

if ($notification_id<=0 || $review_id<=0){
  echo '<section class="card"><h2>Invalid selection</h2><a class="btn" href="new_review_notifications_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO new_review_notifications (notification_id, review_id) VALUES (?, ?)");
$stmt->bind_param("ii", $notification_id, $review_id);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Link created</h2><p class="tag">Notification '.h($notification_id).' ↔ Review '.h($review_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
