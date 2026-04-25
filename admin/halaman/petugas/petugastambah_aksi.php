<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboltambah"]))
    {
        $a = $_POST["nip"];
        $b = $_POST["namapetugas"];
        $c = $_POST["username"];
        $d = $_POST["password"];

        mysqli_query($sambung,"INSERT INTO tb_petugas (nip,nama_petugas,username,password) values ('$a','$b','$c','$d')");
    }

    header("location:../../index.php?page=petugas");
?>