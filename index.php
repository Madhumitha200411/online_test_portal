<!DOCTYPE html>
<html>
<head>
    <title>Online Student Skill Testing Portal</title>
    <link rel="stylesheet" href="assets/css/styles.css">
        <style>
       body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4efe6; /* your color combination */
}

.header {
    padding: 20px;
    text-align: center;
    font-size: 22px;
    color: #333;
    font-weight: bold;
}

.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 80px;
}

.hero-content {
    max-width: 500px;
}

.hero-content h1 {
    font-size: 36px;
    margin-bottom: 10px;
    color: #222;
}

.hero-content p {
    font-size: 18px;
    margin-bottom: 30px;
}

.btn-group {
    display: flex;
    gap: 20px;
}

.btn {
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    transition: 0.3s;
}

.btn.admin {
    background: #222;
    color: white;
}

.btn.student {
    background: #5a3e85;
    color: white;
}

.btn:hover {
    opacity: 0.8;
}

.hero-img img {
    width: 420px;
    border-radius: 10px;
}

    </style>

</head>
<body>

</head>

<body>

<h1 style="text-align:center; margin-top:30px;">Online Student Skill Testing Portal</h1>

<div class="container" style="margin-top:50px; text-align:center;">

    <h2>Welcome to the Online Test Portal</h2>
    <p>Your one-stop platform to take tests, learn, and track performance.</p>

    <div class="buttons" style="margin-top:30px;">
        <a href="admin_login.php" class="btn admin">Admin Login</a>
        <a href="login.php" class="btn student">Student Login</a>
    </div>

</div>

</body>
</html>
