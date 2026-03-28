<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Awareness | Companion Circle</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .navbar {
            background-color: #007b5e;
            color: #fff;
            padding: 10px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-left {
            display: flex;
            align-items: center;
        }

        .navbar-left img.logo {
            height: 40px;
            margin-right: 15px;
        }

        .navbar-left h1 {
            margin: 0;
            font-size: 24px;
            color: #FFD700;
            transition: color 0.3s ease;
        }

        .navbar-left h1:hover {
            color: #2F4F4F;
        }

        .navbar a.back-btn {
            background-color: #FFD700;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .navbar a.back-btn:hover {
            background-color: #2F4F4F;
            color: #FFD700;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
            text-align: center;
        }

        .container h2 {
            color: #007b5e;
            font-size: 28px;
            margin-top: 10px;
        }

        .tips {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
            justify-content: center;
        }

        .tip-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
        }

        .tip-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .tip-card h3 {
            margin: 0 0 10px;
            color: #007b5e;
        }

        .tip-card p {
            font-size: 15px;
            line-height: 1.5;
            color: #333;
        }

        footer {
            background-color: #eaeaea;
            text-align: center;
            padding: 15px;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="navbar-left">
            <img src="cep_images/logo.png" alt="Logo" class="logo"> <!-- Replace with your logo path -->
            <h1>Companion Circle</h1>
        </div>
        <a href="demo.php" class="back-btn">Back to Dashboard</a>
    </div>

    <div class="container">
        <h2>Health Awareness for Seniors</h2>
        <p>Stay informed, stay healthy. Empowering seniors through wellness knowledge and support.</p>

        <div class="tips">
            <div class="tip-card">
                <img src="C:\xampp\htdocs\CEP Project\cep_images\health_awareness.jpg" alt="Healthy Eating">
                <h3>Healthy Eating</h3>
                <p>Maintain a nutritious diet with plenty of fruits, vegetables, and whole grains to support energy and immunity.</p>
            </div>
            <div class="tip-card">
                <img src="https://via.placeholder.com/400x200?text=Exercise" alt="Stay Active">
                <h3>Stay Active</h3>
                <p>Daily walks or light yoga help improve mobility, reduce stress, and enhance mood.</p>
            </div>
            <div class="tip-card">
                <img src="https://via.placeholder.com/400x200?text=Mind+Matters" alt="Mental Health">
                <h3>Mental Wellness</h3>
                <p>Stay connected with friends and family. Practice mindfulness and hobbies you love.</p>
            </div>
            <div class="tip-card">
                <img src="https://via.placeholder.com/400x200?text=Checkups" alt="Health Checkups">
                <h3>Regular Checkups</h3>
                <p>Visit your doctor regularly to monitor blood pressure, diabetes, and other age-related conditions.</p>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2025 Companion Circle | Health is Happiness
    </footer>

</body>
</html>
