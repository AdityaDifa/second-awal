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
}
