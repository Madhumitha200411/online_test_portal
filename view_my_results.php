<?php
session_start();
include "db.php";

// Only logged-in student can view results
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch results for this student
$sql = "SELECT * FROM results WHERE student_id = $student_id ORDER BY taken_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Results</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h2>My Test Results</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Score</th>
    <th>Total Questions</th>
    <th>Taken At</th>
</tr>

<?php
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['score']."</td>";
        echo "<td>".$row['total']."</td>";
        echo "<td>".$row['taken_at']."</td>";
        echo "</tr>";
    }

} else {
    echo "<tr><td colspan='4'>No results found</td></tr>";
}
?>

</table>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
