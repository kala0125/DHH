<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require(__DIR__ . "/db.php");

/* Safe Count Queries */
$students_result = $conn->query("SELECT COUNT(*) as total FROM students");
$courses_result  = $conn->query("SELECT COUNT(*) as total FROM courses");
$teachers_result = $conn->query("SELECT COUNT(*) as total FROM teachers");
$sessions_result = $conn->query("SELECT COUNT(*) as total FROM sessions");

$students = $students_result ? $students_result->fetch_assoc()['total'] : 0;
$courses  = $courses_result ? $courses_result->fetch_assoc()['total'] : 0;
$teachers = $teachers_result ? $teachers_result->fetch_assoc()['total'] : 0;
$sessions = $sessions_result ? $sessions_result->fetch_assoc()['total'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            background: #f4f6f9;
        }

        /* Top Navbar */
        .topbar {
            height: 60px;
            background: #1f2d3d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .topbar h5 {
            margin: 0;
        }

        .topbar a {
            color: #fff;
            text-decoration: none;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 230px;
            height: 100%;
            background: #1f2d3d;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #cfd8dc;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #32465a;
            color: #fff;
        }

        .sidebar a.active {
            background: #2979ff;
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 230px;
            margin-top: 60px;
            padding: 30px;
        }

        .card-box {
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            color: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .blue { background: #2979ff; }
        .green { background: #2e7d32; }
        .yellow { background: #f9a825; }
        .cyan { background: #00838f; }

        .card-box h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .card-box p {
            margin: 0;
            font-size: 18px;
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <h5>Directorate of Handicrafts & Handloom</h5>
    <div>
        Welcome, <?php echo $_SESSION['username']; ?> |
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="admission.php">Manage Students</a>
    <a href="courses.php">Manage Courses</a>
    <a href="teachers.php">Manage Teachers</a>
    <a href="sessions.php">Manage Sessions</a>
    <a href="tools.php">Manage Tools</a>
    <a href="certificate.php">Certificates</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <h2 class="mb-4">Dashboard Overview</h2>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card-box blue">
                <h1><?php echo $students; ?></h1>
                <p>Total Students</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box green">
                <h1><?php echo $courses; ?></h1>
                <p>Total Courses</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box yellow">
                <h1><?php echo $teachers; ?></h1>
                <p>Total Teachers</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box cyan">
                <h1><?php echo $sessions; ?></h1>
                <p>Total Sessions</p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
