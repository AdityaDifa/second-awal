<?php
// require_once('../koneksi.php');
require_once('../models/UsersModel.php');

header("Content-Type: application/json");

SESSION_START();

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

$idRole = $_POST['idRole'];
$idUser= $_POST['idUser'];

// $data[] = $idRole;
// $data[] = $idUser;

// $sql = 'UPDATE users SET id_role=? WHERE id_user=?';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new UsersModel;
$row = $db->editRoleUser($idRole, $idUser);

if ($row) {
    $sendback = [
        'status' => true,
        'message' => 'success'
    ];
    echo json_encode($sendback);
}
