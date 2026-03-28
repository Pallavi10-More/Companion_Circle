<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
        echo "<div class='container'><p>Please enter your username. <a href='forgot_password.php'>Try again</a></p></div>";
        exit();
    }

    $username = trim($_POST['name']);

    $stmt = $conn->prepare("SELECT * FROM login WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Reset Password</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: Arial, sans-serif;
                background-color: #f2f2f2;
            }
            .container {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .form-box {
                background-color: #fff;
                padding: 30px 40px;
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            .form-box h2 {
                margin-bottom: 20px;
            }
            .form-box label,
            .form-box input {
                display: block;
                width: 100%;
                margin-bottom: 15px;
                font-size: 16px;
            }
            .form-box input {
                padding: 10px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }
            .form-box button {
                background-color: #ffd700;
                color: white;
                padding: 10px 20px;
                font-size: 16px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }
            .form-box button:hover {
                background-color: #ffd700;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="form-box">';

    if ($result->num_rows > 0) {
        echo '
                <h2>Set New Password</h2>
                <form action="reset_password.php" method="post">
                    <input type="hidden" name="username" value="' . htmlspecialchars($username) . '">
                    <label>New Password:</label>
                    <input type="password" name="new_password" required><br>
                    <button type="submit">Reset Password</button>
                </form>';
    } else {
        echo "<p>Username not found. <a href='forgot_password.php'>Try again</a></p>";
    }

    echo '    </div>
        </div>
    </body>
    </html>';
} else {
    echo "<p>Invalid request method.</p>";
}
?>
