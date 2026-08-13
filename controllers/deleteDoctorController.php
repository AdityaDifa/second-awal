<?php

session_start();
header("Content-Type: application/json");

if ($_SESSION['role'] != "admin") {
    $sendback = [
        'status' => true,
        'message' => 'you are not an admin'
    ];
    echo json_encode($sendback);
    exit;
}

// require_once('../koneksi.php');
require_once('../models/DokterModel.php');



if (isset($_POST['idDoctor'])) {
    $idDoctor = $_POST['idDoctor'];

    // $data[] = $id_patient;
    // $sql = "DELETE FROM pasien WHERE id_pasien=?";
    // $row =  $koneksi->prepare($sql);
    // $row->execute($data);

    $db = new DokterModel;
    $row = $db->deleteDoctor($idDoctor);

    $sendback = [
        'status' => true,
        'message' => 'succesfully delete patient data'
    ];
    echo json_encode($sendback);
}
