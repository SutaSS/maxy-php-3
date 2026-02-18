<?php
include 'config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pasien WHERE id='$id'");
$d = mysqli_fetch_array($data);

// Jika tombol update ditekan
if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE pasien SET
        nama_pasien = '$_POST[nama]',
        tanggal_lahir = '$_POST[tgl]',
        jenis_kelamin = '$_POST[jk]',
        alamat = '$_POST[alamat]',
        no_hp = '$_POST[hp]',
        keluhan = '$_POST[keluhan]'
        WHERE id = '$id'
    ");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Form Edit Pasien</title>
    <link rel="stylesheet" href="global.css">
</head>

<body>

    <div class="container">
        <h2>Form Pasien</h2>
        <form method="POST">
            Nama:
            <input type="text" name="nama" value="<?= $d['nama_pasien']; ?>"><br>

            Tanggal Lahir:
            <input type="date" name="tgl" value="<?= $d['tanggal_lahir']; ?>"><br>

            Jenis Kelamin:
            <select name="jk">
                <option value="L" <?= $d['jenis_kelamin'] == "L" ? "selected" : ""; ?>>Laki-laki</option>
                <option value="P" <?= $d['jenis_kelamin'] == "P" ? "selected" : ""; ?>>Perempuan</option>
            </select><br>

            Alamat:
            <textarea name="alamat"><?= $d['alamat']; ?></textarea><br>

            No HP:
            <input type="text" name="hp" value="<?= $d['no_hp']; ?>"><br>

            Keluhan:
            <textarea name="keluhan"><?= $d['keluhan']; ?></textarea><br>

            <button type="submit" name="update" class="btn btn-primary">Update</button>
        </form>
    </div>
</body>

</html>