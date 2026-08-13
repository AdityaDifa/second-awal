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

    function addPatient($name, $birthDate)
    {
        $name = mysqli_real_escape_string($this->koneksi, $name);
        $birthDate = $birthDate;

        $sql = "INSERT INTO pasien(nama, tanggal_lahir) VALUES ('$name','$birthDate')";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function deletePatient($id_patient)
    {
        $sql = "DELETE FROM pasien WHERE id_pasien='$id_patient'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function editPatient($name, $birthDate, $idPatient)
    {
        $name = mysqli_real_escape_string($this->koneksi, $name);

        $sql = "UPDATE pasien SET nama='$name',tanggal_lahir='$birthDate' WHERE id_pasien='$idPatient'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }
}
