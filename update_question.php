<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include "db.php";

$id = $_POST['id'];
$q = $_POST['question'];
$o1 = $_POST['opt1'];
$o2 = $_POST['opt2'];
$o3 = $_POST['opt3'];
$o4 = $_POST['opt4'];
$c = $_POST['correct_option'];

$sql = "UPDATE questions SET 
    question='$q',
    opt1='$o1',
    opt2='$o2',
    opt3='$o3',
    opt4='$o4',
    correct_option='$c'
    WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: view_questions.php");
} else {
    echo "Error updating question.";
}
?>
