<?php
  if(!defined('INDEX')) die("");

  $q = mysqli_query($con, "SELECT foto FROM pegawai WHERE id='$_GET[id]'");
  $d = mysqli_fetch_assoc($q);

  if($d && $d['foto'] != "" && file_exists("images/".
      $d['foto'])){
    unlink("images/".$d['foto']);
  }

  $query = mysqli_query($con, "DELETE FROM pegawai WHERE id='$_GET[id]'");

  if($query){
    echo "Data berhasil dihapus!";
    header("refresh:1; url=?hal=pegawai");
    exit;
  }else{
    echo "Tidak dapat menghapus data!<br>";
    echo mysqli_error($con);
  }
?>