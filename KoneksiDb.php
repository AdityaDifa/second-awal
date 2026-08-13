<?php
class KoneksiDb
{
    var $host = 'localhost';
    var $user  = 'root';
    var $pass = '';
    var $dbname = 'db_rs_rajawali_citra';

    var $koneksi = "";

    function __construct()
    {
        // try {
        //     // buat koneksi dengan database
        //     $this->koneksi = new PDO('mysql:host=localhost;dbname=db_rs_rajawali_citra;', $this->user, $this->pass);
        //     // set error mode
        //     $this->koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // } catch (PDOException $e) {
        //     // tampilkan pesan kesalahan jika koneksi gagal
        //     print "Koneksi atau query bermasalah : " . $e->getMessage() . "<br/>";
        //     die();
        // }

        $this->koneksi = mysqli_connect('localhost', $this->user, $this->pass, $this->dbname);

        $this->koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->dbname);
        if (mysqli_connect_errno()) {
            echo "Koneksi Data Gagal : " . mysqli_connect_error();
        }
    }
}
