<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["namapenulis"];

        mysqli_query($sambung,"INSERT INTO tb_penulis (nama_penulis) values ('$a')");
    }

    header("location:../../index.php?page=penulis");
?>