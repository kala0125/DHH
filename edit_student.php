<?php
session_start();
include("db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

# Get Student ID
if(!isset($_GET['id'])){
    header("Location: admission.php");
    exit();
}

$id = $_GET['id'];

# Fetch Student Data
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: admission.php");
    exit();
}

$student = $result->fetch_assoc();

# Update Student
if(isset($_POST['update_student'])){

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course_id = $_POST['course_id'];

    $update = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, course_id=? WHERE id=?");
    $update->bind_param("sssii", $name, $email, $phone, $course_id, $id);
    $update->execute();

    header("Location: admission.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h2>Edit Student</h2>

<form method="POST" class="row g-3">

<div class="col-md-3">
    <input type="text" name="name" class="form-control"
           value="<?php echo $student['name']; ?>" required>
</div>

<div class="col-md-3">
    <input type="email" name="email" class="form-control"
           value="<?php echo $student['email']; ?>" required>
</div>

<div class="col-md-3">
    <input type="text" name="phone" class="form-control"
           value="<?php echo $student['phone']; ?>" required>
</div>

<div class="col-md-3">
    <select name="course_id" class="form-control" required>
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        while($course = $courses->fetch_assoc()){
            $selected = ($course['id'] == $student['course_id']) ? "selected" : "";
            echo "<option value='{$course['id']}' $selected>
                    {$course['course_name']}
                  </option>";
        }
        ?>
    </select>
</div>

<div class="col-12">
    <button type="submit" name="update_student"
            class="btn btn-success">Update Student</button>

    <a href="admission.php" class="btn btn-secondary">Back</a>
</div>

</form>

</body>
</html>
