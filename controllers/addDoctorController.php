<?php
// require_once('../koneksi.php');
require_once('../models/DokterModel.php');

header("Content-Type: application/json");

SESSION_START();

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

$name = trim($_POST['name']);
$id_role_doctor = trim($_POST['role']);

// $data[] = $name;
// $data[] = $birthDate;

// $sql = 'INSERT INTO pasien(nama, tanggal_lahir) VALUES (?,?)';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new DokterModel;
$row = $db->addDoctor($name, $id_role_doctor);

if ($row) {
    $sendback = [
        'status' => true,
        'message' => 'success'
    ];
    echo json_encode($sendback);
}
