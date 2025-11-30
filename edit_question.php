<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM questions WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h2>Edit Question</h2>

<form method="POST" action="update_question.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Question:<br>
    <textarea name="question" required><?php echo $row['question']; ?></textarea><br><br>

    Option 1:<br>
    <input type="text" name="opt1" value="<?php echo $row['opt1']; ?>" required><br><br>

    Option 2:<br>
    <input type="text" name="opt2" value="<?php echo $row['opt2']; ?>" required><br><br>

    Option 3:<br>
    <input type="text" name="opt3" value="<?php echo $row['opt3']; ?>" required><br><br>

    Option 4:<br>
    <input type="text" name="opt4" value="<?php echo $row['opt4']; ?>" required><br><br>

    Correct Option:<br>
    <input type="text" name="correct_option" value="<?php echo $row['correct_option']; ?>" required><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
