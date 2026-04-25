<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["judul"];
        $b = $_POST["idpinjam"];

        mysqli_query($sambung,"INSERT INTO tb_pinjamandetail (id_buku,id_pinjam) values ('$a','$b')");
    }

    header("location:../../index.php?page=pinjamdetail");
?>