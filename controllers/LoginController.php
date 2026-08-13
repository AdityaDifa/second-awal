<?php

// require_once('../koneksi.php');
require_once('../models/UsersModel.php');
header("Content-Type: application/json");

SESSION_START();

if(!empty($_POST['action'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // $data[] = $email;
    // $data[] = $password;

    // $sql = 'SELECT users.id_user, users.name, roles.role FROM users INNER JOIN roles ON users.id_role = roles.id_role WHERE email=? and password=? ';
    // $row =  $koneksi->prepare($sql);
    // $row->execute($data);
    // $result = $row->fetch();

    $db = new UsersModel;
    $result = $db->cekLogin($email, $password);

    if($result){
        $_SESSION['name'] = $result['name'];
        $_SESSION['role'] = $result['role'];
        $_SESSION['id'] = $result['id_user'];
        $_SESSION['is_login'] = true;

        $sendback = [
            'status' => true
        ];
        echo json_encode($sendback);
    }else{
        $sendback = [
            'status' => false,
            'data' => $db->encrypt_decrypt('decrypt', $password)
        ];
        echo json_encode($sendback);
    }
}