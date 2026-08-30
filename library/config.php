<?php
$host ="localhost";
$user ="root";
$pass ="";
$db   ="pegawai_db";

$con = mysqli_connect($host, $user, $pass, $db);
if(!$con) {
    echo "koneksi gagal: ". mysqli_connect_error();
}
?>