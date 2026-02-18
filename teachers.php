<?php
include("db.php");
?>
<?php
session_start();
include("db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit();
}

/* ADD TEACHER */
if(isset($_POST['add_teacher'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course_id = $_POST['course_id'];

    $stmt = $conn->prepare("INSERT INTO teachers (name,email,phone,course_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi", $name,$email,$phone,$course_id);
    $stmt->execute();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

$result = $conn->query("
    SELECT teachers.*, courses.course_name
    FROM teachers
    JOIN courses ON teachers.course_id = courses.id
");

$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Teachers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

<h2>Manage Teachers</h2>

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
    </div>
    <div class="col-md-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="col-md-3">
        <input type="text" name="phone" class="form-control" placeholder="Phone" required>
    </div>
    <div class="col-md-3">
        <select name="course_id" class="form-control" required>
            <option value="">Select Course</option>
            <?php while($c = $courses->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo $c['course_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-12">
        <button type="submit" name="add_teacher" class="btn btn-primary">Add Teacher</button>
    </div>
</form>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td>
        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>
</body>
</html>
<!-- ================= PAGE NAVIGATION ================= -->
<div class="d-flex justify-content-between mt-4">

    <!-- Back Button -->
    <a href="courses.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <!-- Next Button -->
    <a href="sessions.php" class="btn btn-primary px-4">
        Next →
    </a>

</div>
