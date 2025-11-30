<?php
include "db.php";   // connect to database

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // insert into database
    $sql = "INSERT INTO students (name, email, password) VALUES ('$name', '$email', '$password')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<h3>Student Registered Successfully!</h3>";
    } else {
        echo "<h3>Error: " . mysqli_error($conn) . "</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
   <link rel="stylesheet" href="assets/style.css">


</head>

<body>

<h2>Student Registration Form</h2>

<form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
