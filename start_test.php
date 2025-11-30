<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM questions";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Start Test</title>
   <link rel="stylesheet" href="assets/style.css">


</head>
<body>

<h2>Online Test</h2>

<form action="submit_test.php" method="POST">

<?php
$qno = 1;
while ($row = $result->fetch_assoc()) {
    echo "<p><b>Q$qno: " . $row['question'] . "</b></p>";

    echo "<input type='radio' name='answer[$row[id]]' value='1'> " . $row['option1'] . "<br>";
    echo "<input type='radio' name='answer[$row[id]]' value='2'> " . $row['option2'] . "<br>";
    echo "<input type='radio' name='answer[$row[id]]' value='3'> " . $row['option3'] . "<br>";
    echo "<input type='radio' name='answer[$row[id]]' value='4'> " . $row['option4'] . "<br><br>";

    $qno++;
}
?>

<button type="submit">Submit Test</button>

</form>

</body>
</html>
