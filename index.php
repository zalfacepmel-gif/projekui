<?php
    session_start();
    ob_start();

    include "library/config.php";

    if(empty($_SESSION['username'])){
        echo "<p align='center'> Anda harus login terlebih dahulu!</p>";
        header("refresh:1; url=login.php");
    }else{
        define('INDEX', true);
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        Aplikasi Manajement Pegawai
    </header>

    <div class="container">
        <aside>
            <ul class="menu">
                <li> <a href="?hal=dashboard" class="aktif">Dashboard </a> </li>
                <li> <a href="?hal=pegawai">Data Pegawai </a></li>
                <li> <a href="?hal=jabatan">Data Jabatan </a></li>
                <li> <a href="logout.php" class="logout">Keluar</a></li>

            </ul>
        </aside>
        <section class="main">
            <?php include "konten.php"; ?>
        </section>
    </div>
    <footer>
        Copyright &copy; Zalfaa Adyarrafi
    </footer>
</body>
</html>
<?php
    }
?>