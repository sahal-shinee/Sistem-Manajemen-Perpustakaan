<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idpinjamandetail"];
        $b  = $_POST["judulbuku"];
        $c  = $_POST["idpinjam"];

        mysqli_query($sambung,"UPDATE tb_pinjamandetail SET id_buku='$b', id_pinjam='$c' WHERE id_pinjamandetail='$a'");
    }

    header("location:../../index.php?page=pinjamdetail");
    
?>