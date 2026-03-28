<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $inputPassword = $_POST['password'];

    $name = $conn->real_escape_string($name);
    $sql = "SELECT * FROM login WHERE name = '$name'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($inputPassword == $user['password']) { 
            $_SESSION['user'] = $user['name'];
            echo "success";
        } else {
            echo "wrong_password";
        }
    } else {
        echo "no_account";
    }
}
?>
