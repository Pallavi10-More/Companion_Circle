<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $newPassword =$_POST['new_password'];

    $stmt = $conn->prepare("UPDATE login SET password = ? WHERE name = ?");
    $stmt->bind_param("ss", $newPassword, $username);

    if ($stmt->execute()) {
        echo "Password reset successful! <a href='login.html'>Login here</a>";
    } else {
        echo "Error resetting password. Try again.";
    }
} else {
    echo "Invalid request method.";
}
?>
