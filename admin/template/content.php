    <div class="content">
        <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
                switch($page)
                {
                    case 'home':
                        include "halaman/home/home.php";
                        break;

                    case 'penerbit':
                        include "halaman/penerbit/penerbit.php";
                        break;

                    case 'tambahpenerbit':
                        include "halaman/penerbit/tambahpenerbit.php";
                        break;

                    case 'penerbitedit':
                        include "halaman/penerbit/penerbitedit.php";
                        break;

                    case 'penulis':
                        include "halaman/penulis/penulis.php";
                        break;

                    case 'tambahpenulis':
                        include "halaman/penulis/tambahpenulis.php";
                        break;

                    case 'penulisedit':
                        include "halaman/penulis/penulisedit.php";
                        break;

                    case 'petugas':
                        include "halaman/petugas/petugas.php";
                        break;

                    case 'tambahpetugas':
                        include "halaman/petugas/tambahpetugas.php";
                        break;
                    
                    case 'petugasedit':
                        include "halaman/petugas/petugasedit.php";
                        break;

                    case 'siswa':
                        include "halaman/siswa/siswa.php";
                        break;

                    case 'tambahsiswa':
                        include "halaman/siswa/tambahsiswa.php";
                        break;

                     case 'siswaedit':
                        include "halaman/siswa/siswaedit.php";
                        break;

                    case 'buku':
                        include "halaman/buku/buku.php";
                        break;

                    case 'tambahbuku':
                        include "halaman/buku/tambahbuku.php";
                        break;

                    case 'bukuedit':
                        include "halaman/buku/bukuedit.php";
                        break;

                    case 'pinjam':
                        include "halaman/pinjam/pinjam.php";
                        break;

                    case 'tambahpinjam':
                        include "halaman/pinjam/tambahpinjam.php";
                        break;

                    case 'pinjamedit':
                        include "halaman/pinjam/pinjamedit.php";
                        break;

                    case 'pinjamdetail':
                        include "halaman/pinjamdetail/pinjamdetail.php";
                        break;

                    case 'tambahpinjamdetail':
                        include "halaman/pinjamdetail/tambahpinjamdetail.php";
                        break;

                    case 'pinjamdetailedit':
                        include "halaman/pinjamdetail/pinjamdetailedit.php";
                        break;

                    default:
                        echo "Maaf, halaman yang anda tuju tidak ada";
                        break;
                }
            }
            else
            {
                // jika tidak ada paramater "page" maka akan ke halaman 
                include "halaman/home/home.php";
            }
        ?>
    </div>

</div>