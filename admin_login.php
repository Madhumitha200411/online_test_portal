<?php
session_start();

// If already logged in
if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}

include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($row['password'] == $password) {
            $_SESSION['admin'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid Credentials";
        }
    } else {
        $error = "Invalid Credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<body>

<h1 style="text-align:center; margin-top:200px;">  Admin Login</h1>
<link rel="stylesheet" href="assets/style.css">



<?php if ($error != "") { echo "<p style='color:red'>$error</p>"; } ?>

<form method="POST">
    <div class="container" style="margin-top:50px; text-align:center;">

    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
    </div> 
</form>

</body>
</html>
