<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Successfully Submitted!</h2>
    <p>Your attendance has been recorded.</p>
    <a href="attendance.php" class="btn">Take Another</a>
    <a href="view_records.php" class="btn">View Records</a>
</div>
</body>
</html>
