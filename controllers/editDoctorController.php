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
$id = $_POST['id'];
$role = $_POST['role'];


// $data[] = $name;
// $data[] = $birthDate;
// $data[] = $idPatient;

// $sql = 'UPDATE pasien SET nama=?,tanggal_lahir=? WHERE id_pasien=?';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new DokterModel;
$row = $db->editDoctor($id, $name, $role);

if ($row) {
    $sendback = [
        'status' => true,
        'message' => 'success'
    ];
    echo json_encode($sendback);
}
