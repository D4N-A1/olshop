<?php
require 'function.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // === GAMBAR ===
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // pindahkan file ke folder img
    move_uploaded_file($tmp, "img/" . $gambar);

    mysqli_query($conn, "INSERT INTO produk 
        (Nama_Produk, harga, stok, deskripsi, gambar)
        VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')
    ");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Produk</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Produk" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="number" name="stok" placeholder="Stok" required>
    <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>

    <input type="file" name="gambar" required>

    <button type="submit" name="submit">Simpan</button>
</form>

</body>
</html>
