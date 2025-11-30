<?php
session_start();
include "db.php";

// Only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all results
$sql = "
SELECT results.id, students.name, students.email, results.score, results.total, results.taken_at
FROM results
JOIN students ON results.student_id = students.id
ORDER BY results.taken_at DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View All Results</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h1>All Student Results</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Result ID</th>
        <th>Student Name</th>
        <th>Email</th>
        <th>Score</th>
        <th>Total</th>
        <th>Taken At</th>
    </tr>

<?php
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['score']."</td>";
        echo "<td>".$row['total']."</td>";
        echo "<td>".$row['taken_at']."</td>";
        echo "</tr>";
    }

} else {
    echo "<tr><td colspan='6'>No results found</td></tr>";
}
?>
</table>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
