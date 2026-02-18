<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'employee'){
    header("Location: dashboard.php");
    exit();
}
?>

