<?php
include "koneksi.php";

function getNamaKompetensi($koneksi, $kode) {
    $q = mysqli_query($koneksi, "SELECT komptensi FROM kategori_kelompok WHERE kode='$kode'");
    $d = mysqli_fetch_array($q);
    return $d['komptensi'];
}

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $komptensi = getNamaKompetensi($koneksi, $kode);
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $tahun_angkatan = $_POST['tahun_angkatan'];

    if (empty($nis) || empty($nama) || empty($tahun_angkatan)) {
        echo "<script>alert('Semua field wajib diisi!'); history.back();</script>";
        exit;
    }

    $nama_file = $_FILES['file_foto']['name'];
    $tmp_file = $_FILES['file_foto']['tmp_name'];
    $folder = "foto/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($tmp_file, $folder . $nama_file);

    $query = "INSERT INTO nama_kelas (kode, komptensi, nis, nama, tahun_angkatan, file_foto) 
              VALUES ('$kode', '$komptensi', '$nis', '$nama', '$tahun_angkatan', '$nama_file')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='tampil_modi_database.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>
