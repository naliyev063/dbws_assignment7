<?php
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db_connect.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

page_header('Sign In Result');

if ($username === '' || $password === '') {
  echo "<section class='card'><p>Please enter both username and password.</p></section>";
} else {
  echo "<section class='card'><h2>Welcome, " . htmlspecialchars($username) . "!</h2><p>This is a placeholder sign-in check.</p></section>";
}

page_footer();
?>
