<?php
require_once '../KoneksiDb.php';
class UsersModel extends KoneksiDb
{
    function cekLogin($email, $password)
    {
        $email = mysqli_real_escape_string($this->koneksi, $email);
        $password = mysqli_real_escape_string($this->koneksi, $password);

        $sql = "SELECT users.id_user, users.name, roles.role FROM users INNER JOIN roles ON users.id_role = roles.id_role WHERE email='$email' and password='$password'";
        $query = mysqli_query($this->koneksi, $sql);
        while($row = mysqli_fetch_array($query)){
            $result[] = $row;
        }
        return $result;
    }

    function getAllUsers($idUser)
    {
        $sql = "SELECT * FROM users WHERE NOT id_user='$idUser'";
        $query = mysqli_query($this->koneksi, $sql);
        while($row = mysqli_fetch_array($query)){
            $result[] = $row;
        }
        return $result;
    }

    function editRoleUser($idRole, $idUser)
    {
        $sql = "UPDATE users SET id_role='$idRole' WHERE id_user='$idUser'";
        $query = mysqli_query($this->koneksi, $sql);

        return $query;
    }
}
