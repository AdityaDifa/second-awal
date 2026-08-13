<?php
// require_once('../koneksi.php');
require_once('../models/UsersModel.php');

header("Content-Type: application/json");

SESSION_START();
$idUser = $_SESSION['id'];
// $sql = "SELECT * FROM users WHERE NOT id_user='$idUser'";
// $row =  $koneksi->prepare($sql);
// $row->execute();
// $result = $row->fetchAll();

$db = new UsersModel;
$result = $db->getAllUsers($idUser);

$sendback = [
    'status' => true,
    'data' => $result,
];
echo json_encode($sendback);
