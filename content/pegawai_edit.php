<?php
  if(!defined('INDEX')) die("");

  $query = mysqli_query($con, "SELECT * FROM pegawai WHERE 
    id='$_GET[id]'");
  $data = mysqli_fetch_assoc($query);
?>

<h2 class="judul">Edit Pegawai</h2>
<form method="post" action="?hal=pegawai_update" 
    enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <div class="form-card">
        <div class="form-group">
            <label for="foto">Foto</label>
            <div class="input">
                <input type="file" id="foto" name="foto">
                <img src="images/<?= $data['foto'] ?>" width="150">
            </div>
        </div>

        <div class="form-group">
            <label for="nama">Nama</label>
            <div class="input">
                <input type="text" id="nama" name="nama" 
                value="<?= $data['nama_pegawai'] ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="jk">Jenis Kelamin</label>
            <div class="input-radio-group">
                <label class="radio-label">
                    <input type="radio" name="jk" value="L"
                    <?= ($data['jenis_kelamin'] == 'L') ? 'checked' : '' ?>>
                    Laki-laki
                </label>
                <label class="radio-label">
                    <input type="radio" name="jk" value="P"
                    <?= ($data['jenis_kelamin'] == 'P') ? 'checked' : '' ?>>
                    Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <div class="input">
                <input type="date" id="tanggal" name="tanggal" 
                value="<?= $data['tgl_lahir'] ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <div class="input">
                <select id="jabatan" name="jabatan">
                    <option value=""> -Pilih Jabatan-</option>
                    <?php
                    $queryjabatan = mysqli_query($con, "SELECT * FROM jabatan");
                    while($j = mysqli_fetch_assoc($queryjabatan)){
                    ?>
                        <option value="<?= $j['id'] ?>"
                        <?= ($j['id'] == $data['id']) ? "selected" : "" ?>>
                        <?= $j['nama_jabatan'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="form-group tombol-group">
            <div class="input">
                <input type="submit" value="Simpan" class="tombol simpan">
                <input type="reset" value="Batal" class="tombol reset">
            </div>
        </div>
    </div>
</form>