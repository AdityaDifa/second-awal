<?php
require_once('../koneksiDb.php');

header("Content-Type: application/json");

SESSION_START();

if(isset($_GET['daerah'])){
    $daerah = $_GET['daerah'];
}

if(isset($_GET['induk_daerah'])){
    $induk_daerah = $_GET['induk_daerah'];
}

if(isset($_GET['kode_induk_daerah'])){
    $kode_induk_daerah = $_GET['kode_induk_daerah'];
}

if ($daerah == 'propinsi') {
    $sql = 'SELECT * from mr_propinsi_bps';
} else {
    $sql = 'SELECT * from mr_' . $daerah . '_bps WHERE kode_' . $induk_daerah . "='$kode_induk_daerah'";
}

$db = new KoneksiDb;

// $result = $row->fetchAll();
$query = mysqli_query($db->koneksi, $sql);
while ($row = mysqli_fetch_array($query)) {
    $result[] = $row;
}


$sendback = [
    'status' => true,
    'data' => $result
];
echo json_encode($sendback);
