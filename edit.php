<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM pegawai WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<form method="post">
    <input type="text" name="nama" value="<?= $row['nama']; ?>" required>
    <textarea name="alamat" required><?= $row['alamat']; ?></textarea>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,
        "UPDATE pegawai SET nama='$nama', alamat='$alamat' WHERE id=$id"
    );

    header("Location: index.php");
}
?>
