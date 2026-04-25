<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idpinjam"];
        $b  = $_POST["namasiswa"];
        $c  = $_POST["namapetugas"];
        $d  = date('Y-m-d H:i:s');

        mysqli_query($sambung,"UPDATE tb_pinjam SET id_siswa='$b', id_petugas='$c', waktu_pinjam='$d' WHERE id_pinjam='$a'");
    }

    header("location:../../index.php?page=pinjam");
    
?>