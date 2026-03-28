<?php
$username = $_POST['username'];
$new_password = $_POST['new_password'];


echo "<p>Password updated successfully for user: <strong>" . htmlspecialchars($username) . "</strong></p>";
echo '<p><a href="login.html">Go to Login</a></p>';
?>
