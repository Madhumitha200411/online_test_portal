<?php
session_start();
include "db.php";

// Block direct access
if (!isset($_SESSION['user_id'])) {
    die("<h3>You must login first.</h3>");
}

$student_id = $_SESSION['user_id'];
$score = 0;

if (!isset($_POST['answer'])) {
    $total = 0;
} else {
    foreach ($_POST['answer'] as $qid => $selected) {

        $sql = "SELECT correct_option FROM questions WHERE id = $qid";
        $res = $conn->query($sql);

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();

            if ((int)$selected === (int)$row['correct_option']) {
                $score++;
            }
        }
    }

    $total = count($_POST['answer']);  // count attempted questions
}

// Save to results table
$insert = "INSERT INTO results(student_id, score, total, taken_at)
           VALUES($student_id, $score, $total, NOW())";

$conn->query($insert);

echo "<h1>Your Score: $score / $total</h1>";
echo "<br><a href='dashboard.php'>Back to Dashboard</a>";

?>
