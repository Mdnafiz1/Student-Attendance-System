<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit();
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $statuses = $_POST['status'];

    foreach ($statuses as $student => $status) {
        $stmt = $conn->prepare("INSERT INTO attendance (date, student_name, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $date, $student, $status);
        $stmt->execute();
    }

    $conn->close();
    header("Location: success.php");
    exit();
}
?>
