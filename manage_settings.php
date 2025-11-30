<?php
session_start();
include "db.php";

// Only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Get current settings
$sql = "SELECT * FROM settings LIMIT 1";
$result = $conn->query($sql);

$timer = "";
$total_questions = "";

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $timer = $row['timer'];
    $total_questions = $row['total_questions'];
}

// Save settings
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_timer = $_POST['timer'];
    $new_total = $_POST['total_questions'];

    // Update
    $update = "UPDATE settings SET timer='$new_timer', total_questions='$new_total' WHERE id=1";

    if ($conn->query($update)) {
        echo "<script>alert('Settings Updated Successfully!');</script>";
    } else {
        echo "<script>alert('Error updating settings');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Test Settings</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h1>Manage Test Settings</h1>

<form method="POST">

    <label>Timer (seconds per question):</label><br>
    <input type="number" name="timer" value="<?php echo $timer; ?>" required>
    <br><br>

    <label>Total Questions in Test:</label><br>
    <input type="number" name="total_questions" value="<?php echo $total_questions; ?>" required>
    <br><br>

    <button type="submit">Save Settings</button>

</form>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
