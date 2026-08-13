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
require_once('../models/PasienModel.php');



if (isset($_POST['id'])) {
    $id_patient = $_POST['id'];

    // $data[] = $id_patient;
    // $sql = "DELETE FROM pasien WHERE id_pasien=?";
    // $row =  $koneksi->prepare($sql);
    // $row->execute($data);

    $db = new PasienModel;
    $row = $db->deletePatient($id_patient);

    $sendback = [
        'status' => true,
        'message' => 'succesfully delete patient data'
    ];
    echo json_encode($sendback);
}
