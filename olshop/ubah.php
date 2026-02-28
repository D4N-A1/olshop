<?php
require 'function.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {

    $nama        = $_POST['nama'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];
    $gambar_lama = $_POST['gambar_lama'];

    // =========================
    // CEK UPLOAD GAMBAR
    // =========================
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambar_lama;
    } else {

        $ekstensi = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $ekstensi_valid = ['jpg','jpeg','png'];

        if (!in_array($ekstensi, $ekstensi_valid)) {
            echo "<script>alert('File harus gambar jpg/jpeg/png');</script>";
            exit;
        }

        if ($_FILES['gambar']['size'] > 2000000) {
            echo "<script>alert('Ukuran gambar maksimal 2MB');</script>";
            exit;
        }

        $gambar = uniqid() . '.' . $ekstensi;

        move_uploaded_file($_FILES['gambar']['tmp_name'], 'img/' . $gambar);

        // hapus gambar lama
        if (file_exists('img/' . $gambar_lama)) {
            unlink('img/' . $gambar_lama);
        }
    }

    // =========================
    // UPDATE DATABASE
    // =========================
    mysqli_query($conn, "UPDATE produk SET
        Nama_Produk='$nama',
        harga='$harga',
        stok='$stok',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id=$id
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ubah Produk</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<h2>Ubah Produk</h2>

<form method="post" enctype="multipart/form-data">

<input type="hidden" name="gambar_lama" value="<?= $row['gambar']; ?>">

<label>Gambar Saat Ini:</label><br>
<img src="img/<?= $row['gambar']; ?>" width="120"><br><br>

<label>Ganti Gambar:</label><br>
<input type="file" name="gambar"><br><br>

<input type="text" name="nama" value="<?= $row['Nama_Produk']; ?>" required>
<input type="number" name="harga" value="<?= $row['harga']; ?>" required>
<input type="number" name="stok" value="<?= $row['stok']; ?>" required>
<textarea name="deskripsi" required><?= $row['deskripsi']; ?></textarea>

<br><br>
<button type="submit" name="submit">Simpan Perubahan</button>

</form>

</div>

</body>
</html>