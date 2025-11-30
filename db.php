<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
?>
<?php
$host = "127.0.0.1:3307";
$user = "root";
$pass = "";
$dbname = "online_test_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
