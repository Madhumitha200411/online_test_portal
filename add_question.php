<?php
session_start();

// Only admin should access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
    <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h2>Add New Question</h2>

<form action="save_question.php" method="POST">

    <label>Question:</label><br>
    <textarea name="question" required></textarea><br><br>

    <label>Option 1:</label><br>
    <input type="text" name="option1" required><br><br>

    <label>Option 2:</label><br>
    <input type="text" name="option2" required><br><br>

    <label>Option 3:</label><br>
    <input type="text" name="option3" required><br><br>

    <label>Option 4:</label><br>
    <input type="text" name="option4" required><br><br>

    <label>Correct Option (1,2,3,4):</label><br>
    <input type="number" name="correct_option" min="1" max="4" required><br><br>

    <button type="submit">Add Question</button>
</form>


</body>
</html>
