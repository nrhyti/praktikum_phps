<?php
require 'koneksi.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    die("Data tidak ditemukan!");
}

// ambil data kategori
$kategoriStmt = $pdo->query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="background-color:#f5f7fa;">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center fs-3 fw-bold rounded-top-4">
                    Form Edit Barang
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['error'])) : ?>
                        <div class="alert alert-danger">
                            Harga tidak boleh di bawah 0!
                        </div>
                    <?php endif; ?>
                    <form action="proses_edit.php" method="POST">
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden"
                               name="id"
                               value="<?= $barang['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Barang
                            </label>
                            <input type="text"
                                   name="nama_barang"
                                   class="form-control form-control-lg"
                                   value="<?= $barang['nama_barang']; ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Harga
                            </label>
                            <input type="number"
                                   name="harga"
                                   class="form-control form-control-lg"
                                   min="1"
                                   value="<?= $barang['harga']; ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Stok
                            </label>
                            <input type="number"
                                   name="stok"
                                   class="form-control form-control-lg"
                                   min="1"
                                   value="<?= $barang['stok']; ?>"
                                   required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">
                                Kategori
                            </label>
                            <select name="kategori_id"
                                    class="form-control form-control-lg"
                                    required>
                                <option value="">
                                    -- Pilih Kategori --
                                </option>
                                <?php while($row = $kategoriStmt->fetch()): ?>
                                    <option value="<?= $row['id']; ?>"
                                    <?= $row['id'] == $barang['kategori_id'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($row['nama_kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit"
                                class="btn btn-success btn-lg w-100 rounded-pill mb-2">
                            <i class="bi bi-pencil-square"></i>
                            Update Data
                        </button>
                        <a href="index.php"
                           class="btn btn-secondary btn-lg w-100 rounded-pill">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>