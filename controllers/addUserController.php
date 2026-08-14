<?php
// require_once('../koneksi.php');
require_once('../models/UsersModel.php');

header("Content-Type: application/json");

SESSION_START();

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$id_role = $_POST['role'];

// $data[] = $name;
// $data[] = $birthDate;

// $sql = 'INSERT INTO pasien(nama, tanggal_lahir) VALUES (?,?)';
// $row =  $koneksi->prepare($sql);
// $row->execute($data);

$db = new UsersModel;
try {
    $row = $db->addUser($name, $email, $password, $id_role);
    $sendback = [
        'status' => true,
        'message' => 'User berhasil ditambahkan'
    ];
} catch (Exception $e) {
    $sendback = [
        'status' => false,
        'message' => $e->getMessage() // Akan menampilkan "Email sudah terdaftar!"
    ];
}
echo json_encode($sendback);
