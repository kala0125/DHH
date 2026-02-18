<?php
session_start();
require("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* ================= ADD TOOL ================= */
if (isset($_POST['add_tool'])) {

    $tool_name = $_POST['tool_name'];
    $course_id = $_POST['course_id'];
    $total_quantity = $_POST['total_quantity'];

    $stmt = $conn->prepare("INSERT INTO tools (tool_name, course_id, total_quantity, available_quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siii", $tool_name, $course_id, $total_quantity, $total_quantity);
    $stmt->execute();
}

/* ================= DELETE TOOL ================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM tools WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* ================= FETCH DATA ================= */

$tools = $conn->query("
    SELECT tools.*, courses.course_name 
    FROM tools 
    JOIN courses ON tools.course_id = courses.id
");

/* ================= STATISTICS ================= */

$total_tools = $conn->query("SELECT COUNT(*) as total FROM tools")->fetch_assoc()['total'];

$total_available = $conn->query("SELECT SUM(available_quantity) as available FROM tools")->fetch_assoc()['available'];

$total_quantity = $conn->query("SELECT SUM(total_quantity) as qty FROM tools")->fetch_assoc()['qty'];

$assigned = $total_quantity - $total_available;
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Tools</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.page-card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 25px rgba(0,0,0,0.08);
}
</style>
</head>

<body>
<div class="container mt-5">

<div class="page-card">

<h2 class="mb-4">🛠 Manage Tools</h2>

<!-- ================= ADD TOOL FORM ================= -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
<div class="card-body">
<h5 class="fw-bold mb-3">Add New Tool</h5>

<form method="POST" class="row g-3">

<div class="col-md-4">
<input type="text" name="tool_name" class="form-control" placeholder="Tool Name" required>
</div>

<div class="col-md-3">
<select name="course_id" class="form-select" required>
<option value="">Select Course</option>
<?php
$courses = $conn->query("SELECT * FROM courses");
while($course = $courses->fetch_assoc()){
    echo "<option value='".$course['id']."'>".$course['course_name']."</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<input type="number" name="total_quantity" class="form-control" placeholder="Total Quantity" required>
</div>

<div class="col-md-2">
<button type="submit" name="add_tool" class="btn btn-primary w-100">
Add Tool
</button>
</div>

</form>
</div>
</div>

<!-- ================= STATISTICS ================= -->
<div class="row mb-4">

<div class="col-md-4">
<div class="card shadow-sm border-0 rounded-4 text-center p-3">
<h6>Total Tool Types</h6>
<h3 class="fw-bold text-primary"><?php echo $total_tools ?? 0; ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card shadow-sm border-0 rounded-4 text-center p-3">
<h6>Total Available</h6>
<h3 class="fw-bold text-success"><?php echo $total_available ?? 0; ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card shadow-sm border-0 rounded-4 text-center p-3">
<h6>Total Assigned</h6>
<h3 class="fw-bold text-danger"><?php echo $assigned ?? 0; ?></h3>
</div>
</div>

</div>

<!-- ================= TOOLS TABLE ================= -->
<div class="card shadow-sm border-0 rounded-4">
<div class="card-body">

<h5 class="fw-bold mb-3">Tools Inventory</h5>

<table class="table table-hover align-middle">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Tool</th>
<th>Course</th>
<th>Total</th>
<th>Available</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $tools->fetch_assoc()): ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['tool_name']; ?></td>
<td><?php echo $row['course_name']; ?></td>
<td><?php echo $row['total_quantity']; ?></td>
<td><?php echo $row['available_quantity']; ?></td>

<td>
<?php
if($row['available_quantity'] == 0){
    echo '<span class="badge bg-danger">Out of Stock</span>';
}
elseif($row['available_quantity'] <= 2){
    echo '<span class="badge bg-warning text-dark">Low Stock</span>';
}
else{
    echo '<span class="badge bg-success">Available</span>';
}
?>
</td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this tool?')">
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
</div>

</body>
</html>
<!-- ================= PAGE NAVIGATION ================= -->
<div class="d-flex justify-content-between mt-4">

    <!-- Back Button -->
    <a href="sessions.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <!-- Next Button -->
    <a href="certificate.php" class="btn btn-primary px-4">
        Next →
    </a>

</div>