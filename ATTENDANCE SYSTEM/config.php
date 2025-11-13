<?php
$servername = "localhost";
$username = "root";   // default in XAMPP
$password = "";       // default blank
$dbname = "student_attendance";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
