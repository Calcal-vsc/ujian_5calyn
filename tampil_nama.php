<?php
include "koneksi.php";
?>
<table border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>no</th>
        <th>kode</th>
        <th>kompetensi</th>
        <th>nis</th>
        <th>nama</th>
        <th>tahun_angkatan</th>
        <th>file_foto</th>
    </tr>
    <?php
    if (isset($_GET['kode'])) {
        $kode = $_GET['kode'];
        $query = mysqli_query($koneksi, "SELECT * FROM nama_kelas WHERE kode='$kode'");
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM nama_kelas");
    }

    $no = 1;
    while ($data = mysqli_fetch_array($query)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['kode']; ?></td>
        <td><?php echo $data['komptensi']; ?></td>
        <td><?php echo $data['nis']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['tahun_angkatan']; ?></td>
        <td><?php echo "<img src='uploads/".$data['file_foto']."' width='100' height='100'>"; ?></td>
    </tr>
    <?php } ?>
</table>
