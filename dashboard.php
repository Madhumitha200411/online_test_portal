<?php
session_start();

// Block direct access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Fetch logged-in user details
$uid = $_SESSION['user_id'];
$sql = "SELECT * FROM students WHERE id = $uid LIMIT 1";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">



    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin:0;
            padding:0;
        }
        .container{
            width: 50%;
            margin: 70px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2{
            text-align:center;
            margin-bottom: 10px;
        }
        .profile-box{
            background:#fafafa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom:20px;
            border:1px solid #ddd;
        }
        .buttons a{
            display:block;
            width: 200px;
            text-align:center;
            padding:12px;
            margin:10px auto;
            background:#005eff;
            color:white;
            text-decoration:none;
            border-radius:6px;
            font-size:16px;
        }
        .buttons a:hover{
            background:#0041b3;
        }
        .logout{
            background:#ff3b3b !important;
        }
        .logout:hover{
            background:#c70000 !important;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Welcome, <?php echo $user['name']; ?> 👋</h2>

    <div class="profile-box">
        <h3>Your Profile</h3>
        <p><b>Name:</b> <?php echo $user['name']; ?></p>
        <p><b>Email:</b> <?php echo $user['email']; ?></p>
        <p><b>Student ID:</b> <?php echo $user['id']; ?></p>
    </div>

    <div class="buttons">
        <a href="start_test.php">Start Test</a>
        <a href="view_my_results.php">View My Results</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

</div>

</body>
</html>
