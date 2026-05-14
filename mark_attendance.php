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
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
<h2>Mark Attendance</h2>

<form method="POST">
    <label>Date:</label><br>
    <input type="date" name="date" required><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>USN</th>
            <th>Status</th>
        </tr>

        <?php
        $students = $conn->query("SELECT * FROM students");

        while ($row = $students->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['usn']}</td>
                <td>
                    <input type='radio' name='status[{$row['id']}]' value='Present' required> Present
                    <input type='radio' name='status[{$row['id']}]' value='Absent' required> Absent
                </td>
            </tr>";
        }
        ?>
    </table>

    <br>
    <input type="submit" name="submit" value="Save Attendance">
</form>

<?php
if (isset($_POST['submit'])) {
    $date = $_POST['date'];

    foreach ($_POST['status'] as $student_id => $status) {
        $conn->query("INSERT INTO attendance (student_id, date, status)
                      VALUES ('$student_id', '$date', '$status')");
    }

    echo "<p style='color:green;'>Attendance Saved Successfully!</p>";
}
?>

</div>
</body>
</html>
