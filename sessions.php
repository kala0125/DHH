<?php
session_start();
include("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* =============================
   DELETE SESSION
============================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM sessions WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: sessions.php");
    exit();
}

/* =============================
   ADD SESSION
============================= */
if (isset($_POST['add_session'])) {

    $course_id   = $_POST['course_id'];
    $session_date = $_POST['session_date'];
    $session_time = $_POST['session_time'];

    $stmt = $conn->prepare("
        INSERT INTO sessions (course_id, session_date, session_time)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("iss", $course_id, $session_date, $session_time);
    $stmt->execute();

    header("Location: sessions.php");
    exit();
}

/* =============================
   FETCH SESSIONS
============================= */
$result = $conn->query("
    SELECT sessions.*, courses.course_name
    FROM sessions
    JOIN courses ON sessions.course_id = courses.id
");

/* =============================
   FETCH COURSES
============================= */
$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Sessions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.page-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.table thead {
    background: #1f2d3d;
    color: white;
}

.btn-primary {
    background: #1f2d3d;
    border: none;
}

.btn-primary:hover {
    background: #32465a;
}

.btn-danger {
    border-radius: 6px;
}

h2 {
    font-weight: 600;
}
</style>

</head>
<body class="bg-light">

<div class="container mt-4">

<!-- =============================
     ADD SESSION CARD
================================ -->
<div class="page-card">
    <h2 class="mb-4">📅 Add Session</h2>

    <form method="POST" class="row g-3">

        <div class="col-md-4">
            <select name="course_id" class="form-select" required>
                <option value="">Select Course</option>
                <?php while($course = $courses->fetch_assoc()): ?>
                    <option value="<?php echo $course['id']; ?>">
                        <?php echo $course['course_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-3">
            <input type="date" name="session_date" class="form-control" required>
        </div>

        <div class="col-md-3">
            <input type="text" name="session_time"
                   placeholder="10AM - 12PM"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-2">
            <button type="submit" name="add_session"
                    class="btn btn-primary w-100">
                + Add
            </button>
        </div>

    </form>
</div>

<!-- =============================
     SESSION LIST
================================ -->
<div class="page-card">

    <h2 class="mb-4">📋 Session List</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th width="120">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td><?php echo date("d-m-Y", strtotime($row['session_date'])); ?></td>
                    <td><?php echo $row['session_time']; ?></td>
                    <td>
                        <a href="?delete=<?php echo $row['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this session?')">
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
    <a href="teachers.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <!-- Next Button -->
    <a href="tools.php" class="btn btn-primary px-4">
        Next →
    </a>

</div>
