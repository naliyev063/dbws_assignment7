<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('Notifications — Result');

$user_id = intval($_POST['user_id'] ?? 0);
$type    = $_POST['type'] ?? 'new_review';
$payload_raw = trim($_POST['payload'] ?? '');
$payload = null;
if ($payload_raw !== ''){
  json_decode($payload_raw);
  if (json_last_error() !== JSON_ERROR_NONE){
    echo '<section class="card"><h2>Invalid JSON in payload</h2><a class="btn" href="notifications_input.php">Back</a></section>';
    page_footer(); exit;
  }
  $payload = $payload_raw;
}

$stmt = $conn->prepare("INSERT INTO notifications (user_id, type, payload) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $type, $payload);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>Notification created</h2><p class="tag">ID: '.h($stmt->insert_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
