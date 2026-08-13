<?php
// require_once('../koneksi.php');
require_once('../models/RolesDokterModel.php');

header("Content-Type: application/json");

SESSION_START();

// $sql = 'SELECT * FROM pasien';
// $row =  $koneksi->prepare($sql);
// $row->execute();
// $result = $row->fetchAll();

$db = new RolesDokterModel;
$result = $db->getAllDoctorRole();

$sendback = [
    'status' => true,
    'data' => $result,
    'role'=>$_SESSION['role']
];
echo json_encode($sendback);
