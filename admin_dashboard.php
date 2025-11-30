<?php
session_start();

// only admin can open
if(!isset($_SESSION["admin"])){
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
   <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h2 style="text-align:left; margin-top:50px;">Admin Dashboard</h2>
<div class="container" style="margin-top:50px; text-align:left;">
<a href="add_question.php">➕ Add Questions</a><br><br>
<a href="view_questions.php">📄 View Questions</a><br><br>
<a href="view_students.php">👥 View Students</a><br><br>
<a href="view_results.php">📊 View Results</a><br><br>
<a href="admin_logout.php">Logout</a>
</div> 





</body>
</html>
