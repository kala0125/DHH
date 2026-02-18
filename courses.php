<?php
session_start();
include("db.php");

/* ================= SESSION CHECK ================= */

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit();
}

/* ================= ADD COURSE ================= */

if(isset($_POST['add_course'])){
    $course_name = trim($_POST['course_name']);

    if(!empty($course_name)){
        $stmt = $conn->prepare("INSERT INTO courses (course_name) VALUES (?)");
        $stmt->bind_param("s", $course_name);
        $stmt->execute();
    }
}

/* ================= DELETE COURSE ================= */

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    // Check if students exist in this course
    $check = $conn->query("SELECT COUNT(*) AS total FROM students WHERE course_id = $id");
    $row = $check->fetch_assoc();

    if($row['total'] > 0){
        echo "<script>alert('Cannot delete! Students are enrolled in this course.');</script>";
    } else {
        $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

/* ================= FETCH COURSES WITH STUDENT COUNT ================= */

$result = $conn->query("
SELECT c.id, c.course_name,
COUNT(s.id) AS total_students
FROM courses c
LEFT JOIN students s
ON s.course_id = c.id
GROUP BY c.id
ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Courses</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2 class="mb-4">Manage Courses</h2>

<!-- ================= ADD COURSE FORM ================= -->

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-8">
        <input type="text" name="course_name" class="form-control" placeholder="Course Name" required>
    </div>
    <div class="col-md-4">
        <button type="submit" name="add_course" class="btn btn-primary w-100">
            Add Course
        </button>
    </div>
</form>

<!-- ================= COURSE TABLE ================= -->

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Course Name</th>
    <th>Total Students</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>

    <td><?php echo htmlspecialchars($row['course_name']); ?></td>

    <td>
        <span class="badge bg-success fs-6">
            <?php echo $row['total_students']; ?>
        </span>
    </td>

    <td>
        <a href="?delete=<?php echo $row['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this course?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</div>

</body>
</html>
<!-- ================= PAGE NAVIGATION ================= -->
<div class="d-flex justify-content-between mt-4">

    <!-- Back Button -->
    <a href="admission.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <!-- Next Button -->
    <a href="teachers.php" class="btn btn-primary px-4">
        Next →
    </a>

</div>

