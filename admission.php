<?php
session_start();
require("db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_all'])){

    $upload_dir = "uploads/";

    // ================= BASIC DETAILS =================
    $first_name  = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name   = $_POST['last_name'];
    $mother_name = $_POST['mother_name'];
    $father_name = $_POST['father_name'];
    $parent_mobile = $_POST['parent_mobile'];
    $email = $_POST['email'];
    $phone = $_POST['student_phone'];
    $course_id = $_POST['course_id'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $religion = $_POST['religion'];
    $category = $_POST['category'];
    $certificate_no = $_POST['certificate_of_identification'];
    $aadhar = $_POST['aadhar'];
    $blood_group = $_POST['blood_group'];
    $permanent_address = $_POST['permanent_address'];
    $communication_address = $_POST['communication_address'];
    $technical_qualification = $_POST['technical_qualification'];

    $masked_aadhar = "XXXX-XXXX-" . substr($aadhar, -4);

    // ================= PHOTO UPLOAD =================
    $photo = "";
    if(!empty($_FILES['photo']['name'])){
        $photo = time()."_".$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir.$photo);
    }

    // ================= DOCUMENT UPLOADS =================
    $birth_certificate = "";
    if(!empty($_FILES['birth_certificate']['name'])){
        $birth_certificate = time()."_".$_FILES['birth_certificate']['name'];
        move_uploaded_file($_FILES['birth_certificate']['tmp_name'], $upload_dir.$birth_certificate);
    }

    $school_certificate = "";
    if(!empty($_FILES['school_certificate']['name'])){
        $school_certificate = time()."_".$_FILES['school_certificate']['name'];
        move_uploaded_file($_FILES['school_certificate']['tmp_name'], $upload_dir.$school_certificate);
    }

    $certificate_type = $_POST['certificate_type'];
    $certificate_file = "";
    if(!empty($_FILES['certificate_file']['name'])){
        $certificate_file = time()."_".$_FILES['certificate_file']['name'];
        move_uploaded_file($_FILES['certificate_file']['tmp_name'], $upload_dir.$certificate_file);
    }

    // ================= INSERT STUDENT =================
    $stmt = $conn->prepare("INSERT INTO students 
    (first_name,middle_name,last_name,mother_name,father_name,parent_mobile,
    email,student_phone,course_id,dob,gender,religion,category,
    certificate_of_identification,aadhaar_no,blood_group,
    permanent_address,communication_address,photo,
    birth_certificate,school_certificate,
    certificate_type,certificate_file,
    technical_qualification)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("ssssssssssssssssssssssss",
        $first_name,$middle_name,$last_name,$mother_name,$father_name,$parent_mobile,
        $email,$phone,$course_id,$dob,$gender,$religion,$category,
        $certificate_no,$masked_aadhar,$blood_group,
        $permanent_address,$communication_address,$photo,
        $birth_certificate,$school_certificate,
        $certificate_type,$certificate_file,
        $technical_qualification
    );

    $stmt->execute();

    echo "<script>alert('Admission Submitted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admission Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }
.card-box {
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.photo-preview {
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #ddd;
}
.section-title {
    font-weight:600;
    margin-top:30px;
    border-bottom:2px solid #eee;
    padding-bottom:8px;
}
</style>
</head>

<body>

<div class="container mt-4">

<div class="card-box">

<h3 class="mb-4">🎓 Admission Management</h3>

<form method="POST" enctype="multipart/form-data">

<!-- PHOTO SECTION -->
<div class="text-center mb-4">
    <img src="https://via.placeholder.com/150"
         id="preview"
         class="photo-preview mb-3">
    <br>
    <input type="file" name="photo" accept="image/*"
           onchange="previewImage(event)" class="form-control w-25 mx-auto">
</div>

<div class="row g-3">

<div class="col-md-4"><input type="text" name="first_name" class="form-control" placeholder="First Name" required></div>
<div class="col-md-4"><input type="text" name="middle_name" class="form-control" placeholder="Middle Name"></div>
<div class="col-md-4"><input type="text" name="last_name" class="form-control" placeholder="Last Name"></div>

<div class="col-md-6"><input type="text" name="mother_name" class="form-control" placeholder="Mother Name"></div>
<div class="col-md-6"><input type="text" name="father_name" class="form-control" placeholder="Father Name"></div>

<div class="col-md-6"><input type="text" name="parent_mobile" class="form-control" placeholder="Parent Mobile"></div>
<div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email"></div>

<div class="col-md-6"><input type="text" name="student_phone" class="form-control" placeholder="Student Phone"></div>

<div class="col-md-6">
<select name="course_id" class="form-select">
<option value="">Select Course</option>
<?php
$courses = $conn->query("SELECT * FROM courses");
while($c = $courses->fetch_assoc()){
echo "<option value='".$c['id']."'>".$c['course_name']."</option>";
}
?>
</select>
</div>

<div class="col-md-4"><input type="date" name="dob" class="form-control"></div>
<div class="col-md-4">
<select name="gender" class="form-select">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>
<div class="col-md-4"><input type="text" name="religion" class="form-control" placeholder="Religion"></div>

<div class="col-md-4"><input type="text" name="category" class="form-control" placeholder="Category"></div>
<div class="col-md-4"><input type="text" name="certificate_of_identification" class="form-control" placeholder="Certificate Number"></div>
<div class="col-md-4"><input type="text" name="aadhar" class="form-control" placeholder="Aadhaar Number"></div>

<div class="col-md-4"><input type="text" name="blood_group" class="form-control" placeholder="Blood Group"></div>
<div class="col-md-8"><textarea name="permanent_address" class="form-control" placeholder="Permanent Address"></textarea></div>

<div class="col-md-12"><textarea name="communication_address" class="form-control" placeholder="Communication Address"></textarea></div>

</div>

<h5 class="section-title">📂 Document Upload</h5>

<div class="row g-3">
<div class="col-md-4">
<label>Birth Certificate</label>
<input type="file" name="birth_certificate" class="form-control">
</div>

<div class="col-md-4">
<label>School Certificate</label>
<input type="file" name="school_certificate" class="form-control">
</div>

<div class="col-md-4">
<label>Certificate Type</label>
<select name="Certificate_type" class="form-select">
<option value=" Certificate_Of_Identification">Certificate_Of_Identification</option>
<option value="Residential_Certificate">Residential_Certificate</option>
</select>
<input type="file" name="certificate_file" class="form-control mt-2">
</div>

<div class="col-md-12">
<input type="text" name="technical_qualification" class="form-control" placeholder="Technical Qualification">
</div>
</div>

<h5 class="section-title">📘 Academic Details</h5>

<div class="row g-3">
<div class="col-md-3"><input type="text" name="qualification" class="form-control" placeholder="Highest Qualification"></div>
<div class="col-md-3"><input type="text" name="board" class="form-control" placeholder="Board"></div>
<div class="col-md-3"><input type="text" name="percentage" class="form-control" placeholder="Percentage"></div>
<div class="col-md-3"><input type="text" name="passing_year" class="form-control" placeholder="Passing Year"></div>
</div>

<div class="text-end mt-4">
<button type="submit" name="submit_all" class="btn btn-success px-5">
Submit Admission
</button>
</div>

</form>
</div>
</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>





<?php include("footer.php"); ?>
<!-- ================= PAGE NAVIGATION ================= -->
<div class="d-flex justify-content-between mt-4">

    <!-- Back Button -->
    <a href="dashboard.php" class="btn btn-secondary px-4">
        ← Back
    </a>

    <!-- Next Button -->
    <a href="courses.php" class="btn btn-primary px-4">
        Next →
    </a>

</div>
