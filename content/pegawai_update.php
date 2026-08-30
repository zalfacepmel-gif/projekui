<?php
if(!defined('INDEX')) die("");

$error = "";
$nama_foto = "";

$q = mysqli_query($con, "SELECT foto FROM pegawai WHERE id='$_POST[id]'");
$d = mysqli_fetch_assoc($q);
$foto_lama = $d['foto'];

if($_FILES['foto']['name'] != ""){
  $foto = $_FILES['foto']['name'];
  $lokasi = $_FILES['foto']['tmp_name'];
  $tipefile = $_FILES['foto']['type'];
  $ukuranfile = $_FILES['foto']['size'];
  $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

  if(!in_array($ext, ['jpg','jpeg','png'])){
      $error = "Tipe file tidak didukung!";
  }elseif($ukuranfile > 1024 * 1024){
      $error = "Ukuran file terlalu besar (lebih dari 1MB)!";
  }else{
      $nama_foto = time().'_'.$foto;
      move_uploaded_file($lokasi, "images/".$nama_foto);

      if($foto_lama != "" && file_exists("images/".$foto_lama)){
        unlink("images/".$foto_lama);
      }
  }
}else{
  $nama_foto = $foto_lama;
}

if($error == ""){
  $query = mysqli_query($con, "UPDATE pegawai SET
      foto = '$nama_foto',
      nama_pegawai = '$_POST[nama]',
      jenis_kelamin = '$_POST[jk]',
      tgl_lahir = '$_POST[tanggal]',
      id_jabatan = '$_POST[jabatan]'
    WHERE id = '$_POST[id]'
  ");

  if($query){
    echo "Data berhasil disimpan!";
    header("refresh:1; url=?hal=pegawai");
    exit;
  }else{
    echo "Tidak dapat menyimpan data!<br>";
    echo mysqli_error($con);
  }
}else{
  echo $error;
  header("refresh:1; url=?hal=pegawai_edit&id=$_POST[id]");
  exit;
}
?>