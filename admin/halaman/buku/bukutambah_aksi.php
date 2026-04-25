<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["kodebuku"];
        $b = $_POST["judul"];
        $c = $_POST["idpenulis"];
        $d = $_POST["idpenerbit"];

        mysqli_query($sambung,"INSERT INTO tbl_buku (kode_buku,judul,id_penulis,id_penerbit) values ('$a','$b','$c','$d')");
    }

    header("location:../../index.php?page=buku");
?>