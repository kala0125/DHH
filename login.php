<?php
session_start();
require("db.php");

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    // Check username + role first
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        // Verify hashed password
        if(password_verify($password, $row['password'])){

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid Username or Password!";
        }

    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f2f4f7;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI', sans-serif;
}

.login-card{
    width:480px;
    background:white;
    padding:50px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.1);
    text-align:center;
}

.logo{
    width:120px;
    margin-bottom:25px;
    filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.2));
}

h3{
    font-weight:600;
    margin-bottom:5px;
}

.subtitle{
    color:#6c757d;
    font-size:14px;
    margin-bottom:25px;
}

.role-btns{
    margin-bottom:25px;
}

.role-btns input[type="radio"]{
    display:none;
}

.role-btns label{
    padding:8px 20px;
    border-radius:8px;
    border:1px solid #ced4da;
    cursor:pointer;
    margin:0 6px;
    transition:0.3s;
    font-weight:500;
}

.role-btns input:checked + label{
    background:#1f2d3d;
    color:white;
    border:none;
}

.form-control{
    border-radius:8px;
    padding:12px 15px;
    margin-bottom:18px;
}

.login-btn{
    background:#1f2d3d;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    width:100%;
    font-weight:500;
    transition:0.3s;
}

.login-btn:hover{
    background:#34495e;
}

.error-text{
    color:red;
    margin-top:10px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="login-card">

    <!-- Change logo path if needed -->
    <img src="logo.png.png" class="logo" alt="Logo">

    <h3>Directorate of Handicrafts & Handloom</h3>
    <div class="subtitle">Official Management Portal</div>

    <form method="POST">

        <div class="role-btns">
            <input type="radio" name="role" value="admin" id="admin" checked>
            <label for="admin">Admin</label>

            <input type="radio" name="role" value="employee" id="employee">
            <label for="employee">Employee</label>

            <input type="radio" name="role" value="student" id="student">
            <label for="student">Student</label>
        </div>

        <input type="text" name="username" class="form-control" placeholder="Username" required>

        <input type="password" name="password" class="form-control" placeholder="Password" required>

        <button type="submit" name="login" class="login-btn">
            Login
        </button>

        <?php if($error!=""){ ?>
            <div class="error-text"><?php echo $error; ?></div>
        <?php } ?>

    </form>

</div>

</body>
</html>
