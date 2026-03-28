<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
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
        <div class="form-box">
            <h2>Forgot Password</h2>
            <form action="verify_security.php" method="POST">
                <label for="name">Username:</label>
                <input type="text" name="name" id="name" required>
                <button type="submit">Verify</button>
            </form>
        </div>
    </div>
</body>
</html>
