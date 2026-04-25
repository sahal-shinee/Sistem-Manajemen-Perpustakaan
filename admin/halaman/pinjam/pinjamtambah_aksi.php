<?php
include "../../../koneksi.php";

if (isset($_POST["tomboltambah"])) {
    $idsiswa   = $_POST["idsiswa"];
    $idpetugas = $_POST["idpetugas"];
    $waktu     = date('Y-m-d H:i:s');
    $buku      = $_POST["buku"]; // array berisi id buku yang dipilih

    // Simpan ke tb_pinjam
    mysqli_query($sambung, "INSERT INTO tb_pinjam (id_siswa, id_petugas, waktu_pinjam) 
                             VALUES ('$idsiswa', '$idpetugas', '$waktu')");

    // Ambil id pinjam terakhir
    $idpinjam = mysqli_insert_id($sambung);

    // Simpan ke tb_pinjamandetail
    foreach ($buku as $idbuku) {
        mysqli_query($sambung,
            "INSERT INTO tb_pinjamandetail (id_pinjam, id_buku) 
             VALUES ('$idpinjam', '$idbuku')"
        );
    }

    // Redirect ke halaman utama
    header("Location: ../../index.php?page=pinjam");
}
?>
