<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idpetugas"];
        $b  = $_POST["nip"];
        $c  = $_POST["namapetugas"];
        $d  = $_POST["username"];
        $e  = $_POST["password"];

        mysqli_query($sambung,"UPDATE tb_petugas SET nip='$b', nama_petugas='$c', username='$d',
                                                    password='$e' WHERE id_petugas='$a'");
    }

    header("location:../../index.php?page=petugas");
?>