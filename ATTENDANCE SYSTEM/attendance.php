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
    <title>Attendance Sheet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Attendance</h2>

    <form method="post" action="submit.php" id="attendanceForm">
        <label for="date">Date:</label>
        <input type="date" name="date" required><br><br>

        <table>
            <tr><th>Name</th><th>Attendance</th></tr>

            <?php
            // You can expand this list
            $students = [
                "John Doe",
                "Jane Smith",
                "Alex Brown",
                "Sara Khan",
                "David Lee",
                "Emily Johnson",
                "Michael Clark",
                "Sophia Turner",
                "Robert Adams",
                "Olivia White"
            ];

            foreach ($students as $name) {
                echo "<tr>
                        <td>$name</td>
                        <td>
                            <input type='radio' name='status[$name]' value='Present' required> Present
                            <input type='radio' name='status[$name]' value='Absent'> Absent
                        </td>
                      </tr>";
            }
            ?>
        </table>
        <button type="submit">Submit Attendance</button>
    </form>

    <br>
    <a href="view_records.php" class="btn">View Records</a>
</div>
<script src="script.js"></script>
</body>
</html>
