<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $livealone = $_POST['live_alone'];
    $issue = $_POST['health_issue'];
    $issue_name = isset($_POST['health_details']) ? $_POST['health_details'] : '';

    // Insert into register table
    $sql = "INSERT INTO register (name, contact, age, address, password, livealone, issue, issue_name) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisssss", $name, $contact, $age, $address, $password, $livealone, $issue, $issue_name);

    // Insert into login table (just for login credentials)
    $login_sql = "INSERT INTO login (name, password) VALUES (?, ?)";
    $login_stmt = $conn->prepare($login_sql);
    $login_stmt->bind_param("ss", $name, $password);

    if ($stmt->execute() && $login_stmt->execute()) {
        echo "<script>
            alert('Registration successful! You can now login.');
            window.location.href = 'login.html';
        </script>";
    } else {
        echo "<script>
            alert('Error: Could not complete registration.');
            window.history.back();
        </script>";
    }

    $stmt->close();
    $login_stmt->close();
    $conn->close();
}
?>
