<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["namapenerbit"];
        $b = $_POST["kota"];

        mysqli_query($sambung,"INSERT INTO tb_penerbit (nama_penerbit,kota) values ('$a','$b')");
    }

    header("location:../../index.php?page=penerbit");
?>