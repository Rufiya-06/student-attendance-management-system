<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
<h2>Attendance Records</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Student Name</th>
        <th>USN</th>
        <th>Status</th>
    </tr>

    <?php
    $sql = "SELECT attendance.date, attendance.status, students.name, students.usn
            FROM attendance
            JOIN students ON attendance.student_id = students.id
            ORDER BY attendance.date DESC";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['date']}</td>
                <td>{$row['name']}</td>
                <td>{$row['usn']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
    ?>
</table>

</div>
</body>
</html>
