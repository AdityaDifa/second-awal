<?php
// require_once('../koneksi.php');
require_once('../models/PasienModel.php');

header("Content-Type: application/json");

SESSION_START();

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

$name = trim($_POST['name']);
$address = trim($_POST['address']);
$birthDate = $_POST['birthDate'];
$propinsi = $_POST['propinsi'];
$kabupaten = $_POST['kabupaten'];
$kecamatan = $_POST['kecamatan'];
$desa = $_POST['desa'];

// $data[] = $name;
// $data[] = $birthDate;

// $sql = 'INSERT INTO pasien(nama, tanggal_lahir) VALUES (?,?)';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new PasienModel;
$row = $db->addPatient($name, $address, $birthDate, $propinsi, $kabupaten, $kecamatan, $desa);

if ($row) {
    $sendback = [
        'status' => true,
        'message' => 'success'
    ];
    echo json_encode($sendback);
}
