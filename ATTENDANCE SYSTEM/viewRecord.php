<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit();
}
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Attendance Records</h2>
    <table>
        <tr><th>Date</th><th>Student Name</th><th>Status</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM attendance ORDER BY date DESC, student_name ASC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['date']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No records found</td></tr>";
        }
        ?>
    </table>
    <br>
    <a href="attendance.php" class="btn">Back to Attendance</a>
</div>
</body>
</html>
