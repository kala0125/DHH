<?php
include("db.php");

$id = $_GET['id'];

$result = $conn->query("
    SELECT students.*, courses.course_name
    FROM students
    JOIN courses ON students.course_id = courses.id
    WHERE students.id = $id
");

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>
</head>
<body style="text-align:center; margin-top:100px;">

<h1>Directorate of Handicrafts & Handloom</h1>
<h2>Certificate of Completion</h2>

<p>This is to certify that</p>

<h2><?php echo $row['name']; ?></h2>

<p>has successfully completed the course</p>

<h3><?php echo $row['course_name']; ?></h3>

<br><br>

<button onclick="window.print()">Print Certificate</button>

</body>
</html>
