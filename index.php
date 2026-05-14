<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Student Attendance Management System</h2>

    <a href="add_student.php">➕ Add Student</a><br><br>
    <a href="mark_attendance.php">📝 Mark Attendance</a><br><br>
    <a href="view_attendance.php">📊 View Attendance</a>
</div>

</body>
</html>
