<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $sql = "SELECT * FROM students WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        if ($row['password'] == $password) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid Email or Password";
        }

    } else {
        $error = "Invalid Email or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="assets/style.css"> <!-- Correct path -->
</head>

<body class="login-body">

<div class="login-container">

    <h2 style="text-align:center; margin-top:100px;" class="login-title">Student Login</h2>

    <?php if ($error != "") { ?>
        <p class="error"><?= $error ?></p>
    <?php } ?>

    <form method="POST" class="login-form">
        <div class="container" style="margin-top:50px; text-align:center;">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required><br><br>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>,<br><br>

        <button type="submit" class="btn-primary">Login</button>
        </div>
    </form>

    <p class="register-text">
        <div class="container" style="margin-top:50px; text-align:center;">
        Don’t have an account?
        <a href="register.php">Register here</a>
        </div>
    </p>

</div>

</body>
</html>
