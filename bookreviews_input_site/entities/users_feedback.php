<?php
require __DIR__ . '/../includes/db_connect.php';
require __DIR__ . '/../includes/layout.php';
page_header('Users — Result');

$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
if ($username === '') $errors[] = "Username required";
if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

if ($errors){
  echo '<section class="card"><h2>Could not create user</h2><ul>';
  foreach($errors as $e){ echo '<li>'.h($e).'</li>'; }
  echo '</ul><a class="btn" href="users_input.php">Back</a></section>';
  page_footer(); exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (email, username, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $username, $hash);

echo '<section class="card">';
if ($stmt->execute()){
  echo '<h2>User created</h2><p class="tag">ID: '.h($stmt->insert_id).'</p>';
} else {
  echo '<h2>Error</h2><p class="tag">'.h($stmt->error).'</p>';
}
echo '<p><a class="btn" href="../maintenance.php">Back to Maintenance</a></p></section>';
page_footer();
?>
