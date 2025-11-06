<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
require __DIR__.'/../includes/db_connect.php';
require __DIR__.'/../includes/layout.php';
page_header('ModerationActions — Result');

$moderator_id = intval($_POST['moderator_id'] ?? 0);
$review_id    = intval($_POST['review_id'] ?? 0);
$action       = $_POST['action'] ?? 'hide';
$reason       = trim($_POST['reason'] ?? '');

if ($moderator_id<=0 || $review_id<=0 || !in_array($action, ['hide','unhide'])){
  echo '<section class="card"><h2>Invalid input</h2><a class="btn" href="moderation_actions_input.php">Back</a></section>';
  page_footer(); exit;
}

$stmt = $conn->prepare("INSERT INTO moderation_actions (moderator_id, review_id, action, reason) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $moderator_id, $review_id, $action, $reason);
echo '<section class="card">';
if ($stmt->execute()){
  // fetch review visibility
  $res = $conn->query("SELECT is_hidden FROM reviews WHERE review_id=".$review_id);
  $vis = $res ? ($res->fetch_assoc()['is_hidden'] ? 'hidden' : 'visible') : 'unknown';
  echo '<h2>Action recorded</h2><p class="tag">Review is now '.h($vis).'.</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
