<?php
require 'function.php';
$result = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>A OLSHOP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>A OLSHOP</h2>

<div class="card">
<a href="tambah.php">+ Tambah Produk</a>

<table>
    ...
</table>
</div>

</div>

</body>


<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Deskripsi</th>
    <th>Gambar</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; ?>
<?php while ($row = mysqli_fetch_assoc($result)) : ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['Nama_Produk']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td><?= $row['stok']; ?></td>
    <td><?= $row['deskripsi']; ?></td>
    <td>
        <img src="img/<?= $row['gambar']; ?>" width="80">
    </td>
    <td>
        <a href="ubah.php?id=<?= $row['id']; ?>">✏️ Ubah</a> |
        <a href="hapus.php?id=<?= $row['id']; ?>"
        onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
