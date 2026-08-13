<?php
require_once '../KoneksiDb.php';
class RolesDokterModel extends KoneksiDb
{
    function getAllDoctorRole()
    {
        $sql = 'SELECT * FROM roles_dokter';
        $query = mysqli_query($this->koneksi, $sql);
        while($row = mysqli_fetch_array($query)){
            $result[] = $row;
        }

        return $result;
    }

    function addRole($roleName){
        $roleName = mysqli_real_escape_string($this->koneksi, $roleName);
        $status = 'failed';

        $check_sql = "SELECT * FROM roles_dokter WHERE nama_role = '$roleName'";
        $check_query = mysqli_query($this->koneksi, $check_sql);

        if(mysqli_num_rows($check_query) == 0){
            $sql = "INSERT INTO roles_dokter(nama_role) VALUES ('$roleName')";
            $query = mysqli_query($this->koneksi, $sql);

            if($query){
                $status = 'success';
            }
        }

        return $status;
    }
}
