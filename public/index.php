<?php require_once __DIR__ . '/../inc/header.php'; ?>

<div class="hero-section no-image mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Temukan Gaya Sempurna Anda</h1>
        <p class="lead mb-4">Sewa pakaian premium untuk pernikahan, pesta, dan acara spesial.</p>
        <a href="browse.php" class="btn btn-light btn-lg px-4 gap-3">Jelajahi Koleksi</a>
        <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-outline-light btn-lg px-4">Daftar Sekarang</a>
        <?php endif; ?>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2>Mengapa Memilih Kami?</h2>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <i class="bi bi-gem text-primary fs-1 mb-3"></i>
                <h5 class="card-title">Kualitas Premium</h5>
                <p class="card-text">Kami memeriksa dan membersihkan setiap item untuk memastikan terlihat baru untuk
                    acara Anda.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <i class="bi bi-wallet2 text-primary fs-1 mb-3"></i>
                <h5 class="card-title">Harga Terjangkau</h5>
                <p class="card-text">Tampil mewah tanpa menguras kantong. Ketentuan sewa yang fleksibel.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <i class="bi bi-clock-history text-primary fs-1 mb-3"></i>
                <h5 class="card-title">Pemesanan Mudah</h5>
                <p class="card-text">Pesan online dalam hitungan menit. Ambil di toko atau dikirim ke tempat Anda.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Section -->
<div class="row">
    <div class="col-12 d-flex justify-content-between align-items-center mb-4">
        <h2>Item Unggulan</h2>
        <a href="browse.php" class="btn btn-outline-primary">Lihat Semua</a>
    </div>

    <?php
    $stmt = $pdo->query("SELECT c.*, cat.name as category_name FROM clothes c LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY RAND() LIMIT 16");
    $featuredItems = $stmt->fetchAll();
    ?>

    <?php foreach ($featuredItems as $item): ?>
        <div class="col-md-3 mb-4">
            <div class="card card-product h-100">
                <?php if ($item['image_path']): ?>
                    <img src="<?php echo BASE_URL . '/uploads/' . h($item['image_path']); ?>" class="card-img-top"
                        alt="<?php echo h($item['name']); ?>" style="height: 300px; object-fit: cover;">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x400?text=No+Image" class="card-img-top" alt="No Image">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">
                        <?php echo h($item['name']); ?>
                    </h5>
                    <p class="card-text text-muted">
                        <?php echo h($item['category_name'] ?? 'Umum'); ?> - Ukuran
                        <?php echo h($item['size']); ?>
                    </p>
                    <div class="mt-auto">
                        <h5 class="text-primary fw-bold">
                            <?php echo formatRupiah($item['price_per_day']); ?> / day
                        </h5>
                        <a href="view_cloth.php?id=<?php echo $item['id']; ?>"
                            class="btn btn-sm btn-primary w-100 mt-2">Lihat
                            Detail</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>