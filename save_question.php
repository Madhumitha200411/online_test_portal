<?php
include "db.php";
session_start();

// If admin is not logged in, redirect
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_option = $_POST['correct_option'];

    // Correct SQL using correct column names
    $sql = "INSERT INTO questions (question, option1, option2, option3, option4, correct_option)
            VALUES ('$question', '$option1', '$option2', '$option3', '$option4', '$correct_option')";

    if ($conn->query($sql)) {
        header("Location: admin_dashboard.php?msg=Question Added");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
