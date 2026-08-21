<?php
require_once "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog UMKM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <div class="brand">🛍️ Katalog UMKM</div>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="admin/">Admin</a>
    </div>
</nav>

<section class="hero">
    <div>
        <span class="badge">Produk Lokal Pilihan</span>
        <h1>Temukan Produk UMKM<br>yang Menarik.</h1>
        <p>Katalog digital sederhana untuk menampilkan produk, harga, dan informasi UMKM secara rapi.</p>
        <a class="btn" href="#produk">Lihat Produk →</a>
    </div>
</section>

<section id="produk" class="section">
    <div class="section-title">
        <div>
            <h2>Produk Terbaru</h2>
            <p>Pilihan produk yang tersedia saat ini.</p>
        </div>
    </div>

    <div class="grid">
        <?php while($row = mysqli_fetch_assoc($data)): ?>
            <div class="card">
                <?php if (!empty($row['gambar'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                <?php else: ?>
                    <div class="no-image">📦</div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="category"><?= htmlspecialchars($row['kategori']) ?></span>
                    <h3><?= htmlspecialchars($row['nama_produk']) ?></h3>
                    <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <strong>Rp <?= number_format($row['harga'], 0, ',', '.') ?></strong>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<footer>© 2026 Katalog UMKM</footer>
</body>
</html>
