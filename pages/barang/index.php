<?php
require 'koneksi.php';

// Menyiapkan Query
$stmt = $pdo->query("SELECT barang.*, kategori.nama_kategori
                      FROM barang
                      JOIN kategori ON barang.kategori_id = kategori.id");

$kategori_list = $pdo->query("SELECT * FROM kategori")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        table {
            font-size: 14px;
        }

        td, th {
            padding: 8px !important;
            vertical-align: middle;
        }

        h4 {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Data telah <strong><?= htmlspecialchars($_GET['pesan']) ?></strong>!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h4 class="mb-3">Data Barang Toko</h4>

    <div class="d-flex gap-2 mb-3">

        <a href="?page=barangtambah" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Barang
        </a>

        <a href="reports/cetak.php" target="_blank" class="btn btn-sm btn-success">
            <i class="fa-solid fa-print"></i> Cetak PDF
        </a>

        <div class="dropdown d-inline-block">
            <button class="btn btn-sm btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fa-solid fa-filter"></i> Cetak per Kategori
            </button>

            <ul class="dropdown-menu">
                <?php foreach ($kategori_list as $kat): ?>
                    <li>
                        <a class="dropdown-item"
                           href="cetak.php?id_kategori=<?= $kat['id'] ?>"
                           target="_blank">

                            <?= htmlspecialchars($kat['nama_kategori']) ?>

                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>

    <table class="table table-sm table-striped table-hover">

        <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status Stok</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>

        <?php $no = 1; ?>

        <?php while ($row = $stmt->fetch()): ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= htmlspecialchars($row['nama_barang']); ?></td>

                <td><?= $row['nama_kategori']; ?></td>

                <td>
                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                </td>

                <td><?= $row['stok']; ?></td>

                <td>
                    <?php if ($row['stok'] < 5): ?>

                        <span class="text-danger fw-bold">
                            Hampir Habis
                        </span>

                    <?php else: ?>

                        <span class="text-success fw-bold">
                            Tersedia
                        </span>

                    <?php endif; ?>
                </td>

                <td>

                    <a href="edit.php?id=<?= $row['id']; ?>"
                       class="btn btn-warning btn-sm">

                        <i class="fa-solid fa-pen"></i> Edit

                    </a>

                    <form action="proses_hapus.php"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Yakin hapus data?')">

                        <input type="hidden" name="_method" value="DELETE">

                        <input type="hidden"
                               name="id"
                               value="<?= $row['id']; ?>">

                        <button type="submit"
                                class="btn btn-danger btn-sm">

                            <i class="fa-solid fa-trash"></i> Hapus

                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>