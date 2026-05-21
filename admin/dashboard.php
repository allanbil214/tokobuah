<?php
require_once 'auth.php';
include '../layouts/header.php';

$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
$produk = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-speedometer2"></i> Dashboard Produk</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </button>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= htmlspecialchars($_GET['pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Nama Buah</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($produk as $row): ?>
                        <?php
                            $gambarTabel = !empty($row['gambar'])
                                ? BASE_URL . 'assets/uploads/' . $row['gambar']
                                : 'https://placehold.co/60x60?text=No+Image';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><img src="<?= $gambarTabel ?>" width="60" height="60" style="object-fit:cover;border-radius:6px;"></td>
                            <td><?= $row['nama_buah'] ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td><?= substr($row['deskripsi'], 0, 60) ?>...</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="aksi/hapus.php?id=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-danger btn-hapus"
                                   data-nama="<?= $row['nama_buah'] ?>">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="aksi/tambah.php" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Produk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Buah</label>
                    <input type="text" name="nama_buah" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: jpg, jpeg, png. Kosongkan jika tidak ingin upload gambar.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($produk as $row): ?>
    <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="aksi/edit.php" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Buah</label>
                        <input type="text" name="nama_buah" class="form-control" value="<?= $row['nama_buah'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required><?= $row['deskripsi'] ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <?php if (!empty($row['gambar'])): ?>
                            <div class="mb-2">
                                <img src="<?= BASE_URL ?>assets/uploads/<?= $row['gambar'] ?>" width="80" height="80" style="object-fit:cover;border-radius:6px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?php include '../layouts/footer.php'; ?>
