<?php
session_start();

// only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include "db.php"; // ✔ REQUIRED to use $conn
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Questions</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h1>All Questions</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Question</th>
        <th>Option 1</th>
        <th>Option 2</th>
        <th>Option 3</th>
        <th>Option 4</th>
        <th>Correct Option</th>
    </tr>

    <?php
    $sql = "SELECT * FROM questions";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['question'] . "</td>";
            echo "<td>" . $row['option1'] . "</td>";
            echo "<td>" . $row['option2'] . "</td>";
            echo "<td>" . $row['option3'] . "</td>";
            echo "<td>" . $row['option4'] . "</td>";
            echo "<td>" . $row['correct_option'] . "</td>";
            echo "</tr>";
        }

    } else {
        echo "<tr><td colspan='7'>No questions found</td></tr>";
    }
    ?>

</table>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
