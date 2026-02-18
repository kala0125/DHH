<?php
if(!isset($_SESSION)){
    session_start();
}

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Directorate Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Directorate of Handicrafts & Handloom</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?></span>
    </div>
</nav>

<div class="container mt-4">
