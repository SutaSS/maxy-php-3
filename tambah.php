<?php
include 'config/koneksi.php';

if (isset($_POST['submit'])) {
    mysqli_query($conn, "INSERT INTO pasien 
    VALUES ('',
    '$_POST[nama]',
    '$_POST[tgl]',
    '$_POST[jk]',
    '$_POST[alamat]',
    '$_POST[hp]',
    '$_POST[keluhan]',
    NOW())");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Form Pasien</title>
    <link rel="stylesheet" href="global.css">
</head>

<body>

    <div class="container">
        <h2>Form Pasien</h2>
        <form method="POST">
            Nama: <input type="text" name="nama"><br>
            Tanggal Lahir: <input type="date" name="tgl"><br>
            Jenis Kelamin:
            <select name="jk">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select><br>
            Alamat: <textarea name="alamat"></textarea><br>
            No HP: <input type="text" name="hp"><br>
            Keluhan: <textarea name="keluhan"></textarea><br>
            <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</body>

</html>