<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["nis"];
        $b = $_POST["namasiswa"];
        $c = $_POST["kelas"];
        $d = $_POST["nohp"];

        mysqli_query($sambung,"INSERT INTO tb_siswa (nis,nama_siswa,kelas,nomor_hp) values ('$a','$b','$c','$d')");
    }

    header("location:../../index.php?page=siswa");
?>