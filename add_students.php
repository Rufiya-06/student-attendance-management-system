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
    <title>Add Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
<h2>Add Student</h2>

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>USN:</label><br>
    <input type="text" name="usn" required><br><br>

    <label>Branch:</label><br>
    <input type="text" name="branch" required><br><br>

    <input type="submit" name="submit" value="Add Student">
</form>

<?php
if (isset($_POST['submit'])) {
    $name   = $_POST['name'];
    $usn    = $_POST['usn'];
    $branch = $_POST['branch'];

    $sql = "INSERT INTO students (name, usn, branch) VALUES ('$name', '$usn', '$branch')";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'>Student Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error adding student!</p>";
    }
}
?>
</div>

</body>
</html>
