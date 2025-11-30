<?php
session_start();
include "db.php";

// Fetch all questions
$sql = "SELECT * FROM questions";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Test</title>

    <!-- CSS File -->
   <link rel="stylesheet" href="assets/style.css">


    <script>
        let totalTime = 60; // seconds timer (1 min)

        function startTimer() {
            let timer = setInterval(() => {

                document.getElementById("timer").innerHTML = totalTime;

                if (totalTime <= 0) {
                    clearInterval(timer);
                    document.getElementById("testForm").submit(); // Auto-submit
                }

                totalTime--;
            }, 1000);
        }

        // Disable Back Button
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
    </script>

</head>

<body onload="startTimer()">

    <div class="container">

        <h2>Online Test</h2>
        <h3>Time Left: <span id="timer"></span> seconds</h3>

        <form id="testForm" method="POST" action="submit_test.php">

            <?php
            $qno = 1;
            while ($row = $result->fetch_assoc()) {
            ?>

                <p><b>Q<?php echo $qno++; ?>: <?php echo $row['question']; ?></b></p>

                <input type="radio" name="answer[<?php echo $row['id']; ?>]" value="1">
                <?php echo $row['option1']; ?><br>

                <input type="radio" name="answer[<?php echo $row['id']; ?>]" value="2">
                <?php echo $row['option2']; ?><br>

                <input type="radio" name="answer[<?php echo $row['id']; ?>]" value="3">
                <?php echo $row['option3']; ?><br>

                <input type="radio" name="answer[<?php echo $row['id']; ?>]" value="4">
                <?php echo $row['option4']; ?><br><br>

            <?php } ?>

            <button type="submit">Submit Test</button>

        </form>
    </div>

</body>
</html>
