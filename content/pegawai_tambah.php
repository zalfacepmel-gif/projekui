<?php
    if(!defined('INDEX'))die("");
?>

<h2 class="judul">Tambah Pegawai</h2>
<form method="post" action="?hal=pegawai_insert" enctype="multipart/form-data">

    <div class="form-card">

        <div class="form-group">
            <label for="foto">Foto</label>
            <div class="input">
                <input type="file" id="foto" name="foto">
            </div>
        </div>

        <div class="form-group">
            <label for="nama">Nama</label>
            <div class="input">
                <input type="text" id="nama" name="nama">
            </div>
        </div>

        <div class="form-group">
            <label for="jk">Jenis Kelamin</label>
            <div class="input-radio-group">
                <label class="radio-label">
                    <input type="radio" name="jk" value="L"> Laki-laki
                </label>
                <label class="radio-label">
                    <input type="radio" name="jk" value="P"> Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="tgl_lahir">Tanggal</label>
            <div class="input">
                <input type="date" id="tanggal" name="tanggal">
            </div>
        </div>

        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <div class="input">
                <select id="jabatan" name="jabatan">
                    <option value="">Pilih Jabatan-</option>
                    <?php
                        $queryjabatan = mysqli_query($con, "SELECT * FROM jabatan");
                        while($j = mysqli_fetch_assoc($queryjabatan)){
                            echo "<option value='".$j['id']."'>".$j['nama_jabatan']."</option>";
                        }
                    ?>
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