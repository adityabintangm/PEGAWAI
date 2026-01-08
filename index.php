<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Data Pegawai</h3>
<a href="tambah.php" class="btn btn-primary mb-3">Input Pegawai Baru</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Opsi</th>
    </tr>

    <?php
$result = mysqli_query($conn, "SELECT * FROM pegawai");
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>
