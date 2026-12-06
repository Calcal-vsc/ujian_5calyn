<?php
include "koneksi.php";

$no = $_GET['no'];
$hapus = mysqli_query($koneksi, "DELETE FROM nama_kelas WHERE no='$no'");

if ($hapus) {
    header("location:tampil_modi_database.php");
} else {
    echo "Gagal menghapus data";
}
?>
