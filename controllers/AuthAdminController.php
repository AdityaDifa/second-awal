<?php
if($_SESSION['role'] != "admin"){
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}