<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idsiswa"];
        $b  = $_POST["nis"];
        $c  = $_POST["namasiswa"];
        $d  = $_POST["kelas"];
        $e  = $_POST["nohp"];

        mysqli_query($sambung,"UPDATE tb_siswa SET nis='$b', nama_siswa='$c', kelas='$d',
                                                    nomor_hp='$e' WHERE id_siswa='$a'");
    }

    header("location:../../index.php?page=siswa");
?>