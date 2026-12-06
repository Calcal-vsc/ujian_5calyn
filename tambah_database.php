<?php
include "koneksi.php";
?>
<html>
<head>
    <title>Tambah Database</title>
</head>
<body>
    <form action="proses_simpan.php" method="post" enctype="multipart/form-data">
        <table cellpadding="5">
            <tr>
                <td>Masukkan kompetensi</td>
                <td>
                    <select name="kode">
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM kategori_kelompok");
                        while ($d = mysqli_fetch_array($q)) {
                            echo "<option value='$d[kode]|$d[komptensi]'>$d[komptensi]</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Masukkan nis</td>
                <td><input type="text" name="nis"></td>
            </tr>
            <tr>
                <td>Masukkan nama</td>
                <td><input type="text" name="nama" size="30"></td>
            </tr>
            <tr>
                <td>Masukkan tahun angkatan</td>
                <td><input type="text" name="tahun_angkatan" size="5"></td>
            </tr>
            <tr>
                <td>Upload file foto</td>
                <td><input type="file" name="file_foto"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="simpan" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>
