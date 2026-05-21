<?php
require_once '../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int) $_POST['id'];
    $nama_buah   = mysqli_real_escape_string($koneksi, $_POST['nama_buah']);
    $harga       = (int) $_POST['harga'];
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama'];
    $namaFile    = $gambar_lama;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $folder   = '../../assets/uploads/';
        $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
        $tujuan   = $folder . $namaFile;

        move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan);

        if (!empty($gambar_lama) && file_exists($folder . $gambar_lama)) {
            unlink($folder . $gambar_lama);
        }
    }

    $gambarSql = !empty($namaFile) ? "'$namaFile'" : "NULL";

    $sql = "UPDATE produk SET
                nama_buah = '$nama_buah',
                harga = $harga,
                deskripsi = '$deskripsi',
                gambar = $gambarSql
            WHERE id = $id";

    if (mysqli_query($koneksi, $sql)) {
        header('Location: ../dashboard.php?pesan=Produk berhasil diupdate');
    } else {
        header('Location: ../dashboard.php?pesan=Gagal mengupdate produk');
    }
    exit;
}

header('Location: ../dashboard.php');
exit;
