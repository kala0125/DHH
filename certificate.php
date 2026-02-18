<?php
session_start();
require("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$student = null;
$certificate_no = "CERT-" . rand(1000,9999);
$date = date("d-m-Y");

/* =============================
   GENERATE CERTIFICATE
============================= */
if (isset($_POST['generate'])) {

    $student_id = $_POST['student_id'];

    $stmt = $conn->prepare("
        SELECT 
            CONCAT(s.first_name,' ',s.middle_name,' ',s.last_name) AS name,
            c.course_name
        FROM students s
        JOIN courses c ON s.course_id = c.id
        WHERE s.id = ?
    ");

    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    }
}

/* =============================
   FETCH STUDENTS FOR DROPDOWN
============================= */
$students = $conn->query("
    SELECT id, 
    CONCAT(first_name,' ',middle_name,' ',last_name) AS name
    FROM students
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Certificate Generator</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.page-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.certificate-box {
    border: 12px solid #1f2d3d;
    padding: 60px;
    text-align: center;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}

.certificate-box img {
    width: 140px;
    margin-bottom: 20px;
}

.certificate-box h1 {
    font-size: 48px;
    font-weight: bold;
    color: #1f2d3d;
    margin-bottom: 20px;
}

.certificate-box h2 {
    font-size: 36px;
    margin: 15px 0;
}

.certificate-box h3 {
    font-size: 30px;
    color: #2979ff;
    margin: 15px 0;
}

.signature {
    margin-top: 60px;
}

.signature hr {
    width: 200px;
    margin: auto;
}

.btn-primary {
    background: #1f2d3d;
    border: none;
}

.btn-primary:hover {
    background: #32465a;
}

/* PRINT STYLE */
@media print {
    body * {
        visibility: hidden;
    }

    .certificate-box, .certificate-box * {
        visibility: visible;
    }

    .certificate-box {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: 15px solid #1f2d3d;
    }
}
</style>
</head>

<body>

<div class="container mt-4">

<!-- =============================
     GENERATE FORM
================================ -->
<div class="page-card">
    <h2 class="mb-4">🎓 Generate Certificate</h2>

    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <select name="student_id" class="form-select" required>
                <option value="">Select Student</option>
                <?php while($row = $students->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-3">
            <button type="submit" name="generate"
                    class="btn btn-primary w-100">
                🎓 Generate Certificate
            </button>
        </div>
    </form>
</div>

<?php if($student): ?>

<!-- =============================
     CERTIFICATE DESIGN
================================ -->
<div class="certificate-box">

    <img src="assets/logo.png.png" alt="Logo">

    <p><strong>Certificate No:</strong> <?php echo $certificate_no; ?></p>

    <h1>Certificate of Completion</h1>

    <p>This is to certify that</p>

    <h2><?php echo $student['name']; ?></h2>

    <p>has successfully completed the course</p>

    <h3><?php echo $student['course_name']; ?></h3>

    <p>Date: <?php echo $date; ?></p>

    <div class="signature">
        <hr>
        <p>Director</p>
    </div>

</div>

<div class="mt-4 text-center">
    <button onclick="window.print()" class="btn btn-success px-4">
        🖨 Print Certificate
    </button>
</div>

<?php endif; ?>

<!-- ================= PAGE NAVIGATION ================= -->
<div class="d-flex justify-content-between mt-5 mb-5">

    <a href="tools.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <a href="dashboard.php" class="btn btn-dark px-4">
        🏠 Dashboard
    </a>

</div>

</div>
</body>
</html>
