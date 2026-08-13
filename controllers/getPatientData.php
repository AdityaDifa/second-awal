<?php
require_once('../koneksi.php');
header("Content-Type: application/json");

SESSION_START();

$sql = 'SELECT * FROM pasien';
$row =  $koneksi->prepare($sql);
$row->execute();
$result = $row->fetchAll();

$sendback = [
    'status' => true,
    'data' => $result,
    'role' => $_SESSION['role']
];
echo json_encode($sendback);
