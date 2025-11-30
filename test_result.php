<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$score = $_SESSION['score'];
$total = count($_SESSION['questions']);

// Clear session test data
unset($_SESSION['q_index']);
unset($_SESSION['questions']);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Result</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<h1>Test Completed!</h1>

<h2>Your Score: <?php echo $score . " / " . $total; ?></h2>

<a href="student_dashboard.php">Back to Dashboard</a>

</body>
</html>
