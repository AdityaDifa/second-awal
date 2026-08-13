<?php
// require_once('../koneksi.php');
require_once('../models/RolesDokterModel.php');

header("Content-Type: application/json");

SESSION_START();

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

$roleName = strtolower(trim($_POST['roleName']));

// $data[] = $name;
// $data[] = $birthDate;

// $sql = 'INSERT INTO pasien(nama, tanggal_lahir) VALUES (?,?)';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new RolesDokterModel;
$result = $db->addRole($roleName);

if ($result) {
    $sendback = [
        'status' => $result,
        'message' => 'success'
    ];
}else{
    $sendback = [
        'status' => $result,
        'message' => 'failed'
    ];
}
echo json_encode($sendback);
