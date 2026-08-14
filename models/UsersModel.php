<?php
require_once '../KoneksiDb.php';
class UsersModel extends KoneksiDb
{
    function cekLogin($email, $password)
    {
        $email = mysqli_real_escape_string($this->koneksi, $email);

        $password_encrypt = $this->encrypt_decrypt('encrypt', $password);

        $sql = "SELECT users.id_user, users.name, roles.role FROM users INNER JOIN roles ON users.id_role = roles.id_role WHERE email='$email' and password='$password_encrypt'";
        $query = mysqli_query($this->koneksi, $sql);

        return mysqli_fetch_assoc($query);
    }

    function getAllUsers($idUser)
    {
        $sql = "SELECT * FROM users WHERE NOT id_user='$idUser'";
        $query = mysqli_query($this->koneksi, $sql);
        while ($row = mysqli_fetch_array($query)) {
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

    function addUser($name, $email, $password, $id_role)
    {
        $name = mysqli_real_escape_string($this->koneksi, $name);
        $email = mysqli_real_escape_string($this->koneksi, $email);

        $password_encrypt = $this->encrypt_decrypt('encrypt', $password);


        try {
            $sql = "INSERT INTO users(name, email, password, id_role) VALUES ('$name','$email', '$password_encrypt', '$id_role')";
            $query = mysqli_query($this->koneksi, $sql);

            return $query;
        } catch (Exception $e) {
            if ($e->getCode() == 1062 || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                throw new Exception("Email sudah terdaftar!");
            }
            throw new Exception("Terjadi kesalahan pada server.");
        }
    }

    function encrypt_decrypt($action, $string)
    {
        $output = false;

        $encrypt_method = "AES-256-CBC";
        $secret_key = 'This is my secret key';
        $secret_iv = 'This is my secret iv';

        // hash
        $key = hash('sha256', $secret_key);

        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'encrypt') {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if ($action == 'decrypt') {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }

        return $output;
    }
}
