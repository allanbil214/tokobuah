<?php
require_once 'config/app.php';
include 'layouts/header.php';

$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>

<section class="hero">
    <div class="container">
        <h1>Buah Segar Setiap Hari</h1>
        <p class="lead">Langsung dari kebun ke meja Anda. Kualitas terbaik, harga bersahabat.</p>
        <a href="#produk" class="btn btn-light btn-lg mt-3">
            <i class="bi bi-basket2-fill"></i> Lihat Produk
        </a>
    </div>
</section>

<main class="container my-5" id="produk">
    <h2 class="mb-4 text-center"><i class="bi bi-shop"></i> Produk Kami</h2>
    <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <?php
                $gambar = !empty($row['gambar'])
                    ? BASE_URL . 'assets/uploads/' . $row['gambar']
                    : 'https://placehold.co/600x400?text=No+Image';
            ?>
            <div class="col-md-4 col-lg-3">
                <div class="card card-produk h-100 shadow-sm">
                    <img src="<?= $gambar ?>" class="card-img-top" alt="<?= $row['nama_buah'] ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $row['nama_buah'] ?></h5>
                        <p class="card-text small text-muted"><?= $row['deskripsi'] ?></p>
                        <p class="harga mt-auto">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<?php include 'layouts/footer.php'; ?>
