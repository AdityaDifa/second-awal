<?php
require_once('../koneksi.php');
header("Content-Type: application/json");

SESSION_START();
$idUser = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE NOT id_user='$idUser'";
$row =  $koneksi->prepare($sql);
$row->execute();
$result = $row->fetchAll();

$sendback = [
    'status' => true,
    'data' => $result,
];
echo json_encode($sendback);
