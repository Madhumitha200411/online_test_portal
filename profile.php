<?php
session_start();
include "db.php";

// Block access if student not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$sql = "SELECT * FROM students WHERE id = $student_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h1>Student Profile</h1>

<p><b>Name:</b> <?php echo $row['name']; ?></p>
<p><b>Email:</b> <?php echo $row['email']; ?></p>
<p><b>Registered On:</b> <?php echo $row['created_at']; ?></p>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
