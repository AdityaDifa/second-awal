<?php
require_once('../koneksi.php');
// require_once('../models/DokterModel.php');

header("Content-Type: application/json");

SESSION_START();

$sql = 'SELECT * FROM getdokterdata';
$row =  $koneksi->prepare($sql);
$row->execute();
$result = $row->fetchAll();

// $db = new DokterModel;
// $result = $db->getDoctorData();

$sendback = [
    'status' => true,
    'data' => $result,
];
echo json_encode($sendback);
