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
$idPatient = $_POST['idPatient'];

// $data[] = $name;
// $data[] = $birthDate;
// $data[] = $idPatient;

// $sql = 'UPDATE pasien SET nama=?,tanggal_lahir=? WHERE id_pasien=?';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new PasienModel;
$row = $db->editPatient($name, $birthDate, $address, $idPatient);

if ($row) {
    $sendback = [
        'status' => true,
        'message' => 'success'
    ];
    echo json_encode($sendback);
}
