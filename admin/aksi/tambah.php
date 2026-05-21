<?php
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_buah = mysqli_real_escape_string($koneksi, $_POST['nama_buah']);
    $harga     = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $namaFile  = null;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $folder    = '../../assets/uploads/';
        $namaFile  = time() . '_' . basename($_FILES['gambar']['name']);
        $tujuan    = $folder . $namaFile;

        move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan);
    }

    $gambarSql = $namaFile ? "'$namaFile'" : "NULL";

    $sql = "INSERT INTO produk (nama_buah, harga, deskripsi, gambar)
            VALUES ('$nama_buah', $harga, '$deskripsi', $gambarSql)";

    if (mysqli_query($koneksi, $sql)) {
        header('Location: ../dashboard.php?pesan=Produk berhasil ditambahkan');
    } else {
        header('Location: ../dashboard.php?pesan=Gagal menambahkan produk');
    }
    exit;
}

header('Location: ../dashboard.php');
exit;
