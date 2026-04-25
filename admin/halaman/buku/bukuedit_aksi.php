<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idbuku"];
        $b  = $_POST["kodebuku"];
        $c  = $_POST["judulbuku"];
        $d  = $_POST["penulis"];
        $e  = $_POST["penerbit"];

        mysqli_query($sambung,"UPDATE tbl_buku SET kode_buku='$b',judul='$c',id_penulis='$d',id_penerbit='$e' WHERE id_buku='$a'");
    }

    header("location:../../index.php?page=buku");
?>