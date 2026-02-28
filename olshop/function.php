<?php
$conn = mysqli_connect("localhost", "root", "", "olsop");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* =====================
   QUERY (SELECT)
===================== */
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

/* =====================
   UPLOAD GAMBAR
===================== */
function upload() {
    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        return false;
    }

    $ekstensiValid = ['jpg','jpeg','png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('File bukan gambar!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran terlalu besar!');</script>";
        return false;
    }

    $namaBaru = uniqid();
    $namaBaru .= '.' . $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaBaru);

    return $namaBaru;
}

/* =====================
   TAMBAH
===================== */
function tambah($data) {
    global $conn;

    $nama      = htmlspecialchars($data["Nama_Produk"]);
    $harga     = htmlspecialchars($data["harga"]);
    $stok      = htmlspecialchars($data["stok"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);

    $gambar = upload();
    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO produk
              (Nama_Produk, harga, stok, deskripsi, gambar)
              VALUES
              ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

/* =====================
   HAPUS
===================== */
function hapus($id) {
    global $conn;

    // ambil nama gambar dulu
    $data = query("SELECT gambar FROM produk WHERE id = $id")[0];

    // hapus file dari folder
    if (file_exists('img/' . $data['gambar'])) {
        unlink('img/' . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM produk WHERE id = $id");

    return mysqli_affected_rows($conn);
}

/* =====================
   UBAH
===================== */
function ubah($data) {
    global $conn;

    $id         = $data["id"];
    $nama       = htmlspecialchars($data["Nama_Produk"]);
    $harga      = htmlspecialchars($data["harga"]);
    $stok       = htmlspecialchars($data["stok"]);
    $deskripsi  = htmlspecialchars($data["deskripsi"]);
    $gambarLama = $data["gambarLama"];

    // cek apakah user upload gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
        if (!$gambar) {
            return false;
        }

        // hapus gambar lama
        if (file_exists('img/' . $gambarLama)) {
            unlink('img/' . $gambarLama);
        }
    }

    $query = "UPDATE produk SET
                Nama_Produk = '$nama',
                harga = '$harga',
                stok = '$stok',
                deskripsi = '$deskripsi',
                gambar = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}