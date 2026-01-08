<?php include 'koneksi.php'; ?>

<form method="post">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Alamat</label>
    <textarea name="alamat" required></textarea>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,
        "INSERT INTO pegawai VALUES ('', '$nama', '$alamat')"
    );

    header("Location: index.php");
}
?>
