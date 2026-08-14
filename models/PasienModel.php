<?php
require_once '../KoneksiDb.php';
class PasienModel extends KoneksiDb
{
    function getPatientData()
    {
        $sql = 'SELECT * FROM pasien';
        $query = mysqli_query($this->koneksi, $sql);
        while($row = mysqli_fetch_array($query)){
            $result[] = $row;
        }

        return $result;
    }

    function addPatient($name, $address,$birthDate, $propinsi, $kabupaten, $kecamatan, $desa)
    {
        $name = mysqli_real_escape_string($this->koneksi, $name);
        $address = mysqli_real_escape_string($this->koneksi, $address);
        $birthDate = $birthDate;

        $sql = "INSERT INTO pasien(nama, alamat, tanggal_lahir, kode_propinsi, kode_kabupaten, kode_kecamatan, kode_desa) VALUES ('$name','$address','$birthDate', '$propinsi', '$kabupaten', '$kecamatan', '$desa')";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function deletePatient($id_patient)
    {
        $sql = "DELETE FROM pasien WHERE id_pasien='$id_patient'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function editPatient($name, $birthDate, $address, $idPatient)
    {
        $name = mysqli_real_escape_string($this->koneksi, $name);
        $address = mysqli_real_escape_string($this->koneksi, $address);

        $sql = "UPDATE pasien SET nama='$name',tanggal_lahir='$birthDate', alamat='$address' WHERE id_pasien='$idPatient'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }
}
