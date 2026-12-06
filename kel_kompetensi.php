<?php include "koneksi.php"; ?>
<?php
$query = mysqli_query($koneksi, "SELECT * FROM kategori_kelompok");
while ($data = mysqli_fetch_array($query)) {
    echo "<a href='main.php?kode=" . $data['kode'] . "'>" . $data['komptensi'] . "</a><br>";
}
?>
