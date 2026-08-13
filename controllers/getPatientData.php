<?php
// require_once('../koneksi.php');
require_once('../models/PasienModel.php');

header("Content-Type: application/json");

SESSION_START();

// $sql = 'SELECT * FROM pasien';
// $row =  $koneksi->prepare($sql);
// $row->execute();
// $result = $row->fetchAll();

$db = new PasienModel;
$result = $db->getPatientData();

$sendback = [
    'status' => true,
    'data' => $result,
    'role' => $_SESSION['role']
];
echo json_encode($sendback);
