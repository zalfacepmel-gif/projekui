<?php
    if(!defined('INDEX')) die("");

    $query = mysqli_query($con, "DELETE FROM jabatan WHERE id='$_GET[id]'");

    if($query){
        echo "Data berhasil dihapus!";
        header("refresh:1; url=?hal=jabatan");
        exit;
    }else{
        echo "Tidak dapat menghapus data!<br>";
        echo mysqli_error($con);
    }
?>