<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT r.*, s.name, s.email 
        FROM results r 
        JOIN students s ON r.student_id = s.id
        ORDER BY r.test_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Results</title>
    <link rel="stylesheet" href="assets/css/style.css">


</head>
<body>

<h1>All Student Results</h1>



<table border="1" cellpadding="10">
    <tr>
        <th>Student Name</th>
        <th>Email</th>
        <th>Score</th>
        <th>Total Questions</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['score']; ?></td>
            <td><?= $row['total_questions']; ?></td>
            <td><?= $row['test_date']; ?></td>
        </tr>
    <?php } ?>

</table>

<br>
<a href="admin_dashboard.php">Back</a>

</body>
</html>
