<?php
SESSION_START();

require_once('../koneksi.php');

if (!isset($_SESSION['is_login'])) {
    header('location:http://second-awal.test?message=login_first');
    exit;
}