<?php
    if(!defined('INDEX')) die("");

    if(empty($_POST['nama'])){
        echo "Nama jabatan tidak boleh kosong!";
        exit;
    }

    $query = mysqli_query($con, "UPDATE jabatan SET 
        nama_jabatan = '$_POST[nama]'
        WHERE id='$_POST[id]'");

    if($query){
        echo "Data berhasil disimpan!";
        header("refresh:1; url=?hal=jabatan");
        exit;
    }else{
        echo "Tidak dapat menyimpan data!<br>";
        echo mysqli_error($con);
    }
?>      