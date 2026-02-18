<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Pasien Rumah Sakit</title>
    <link rel="stylesheet" href="global.css">
</head>

<body>

    <div class="container">
        <h2>Data Pasien Rumah Sakit</h2>

        <a href="tambah.php" class="btn btn-success">+ Tambah Pasien</a>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Keluhan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM pasien");
        while ($row = mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_pasien']; ?></td>
                <td><?= $row['tanggal_lahir']; ?></td>
                <td><?= $row['jenis_kelamin']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['keluhan']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
        </table>
    </div>
</body>

</html>