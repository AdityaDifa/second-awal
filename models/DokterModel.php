<?php
require_once '../KoneksiDb.php';
class DokterModel extends KoneksiDb
{
    function getDoctorData()
    {
        $sql = 'SELECT * FROM dokter';
        $query = mysqli_query($this->koneksi, $sql);
        while($row = mysqli_fetch_array($query)){
            $result[] = $row;
        }

        return $result;
    }

    function addDoctor($name, $id_role_doctor){
        $name = mysqli_real_escape_string($this->koneksi, $name);
        $id_role_doctor = mysqli_real_escape_string($this->koneksi, $id_role_doctor);

        $sql = "INSERT INTO dokter(nama, id_doctor_role) VALUES ('$name','$id_role_doctor')";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function deleteDoctor($idDoctor){
        $sql = "DELETE FROM dokter WHERE id='$idDoctor'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }

    function editDoctor($id,$name,$role){
        $name = mysqli_real_escape_string($this->koneksi, $name);

        $sql = "UPDATE dokter SET nama='$name', id_doctor_role='$role' WHERE id='$id'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }
}
