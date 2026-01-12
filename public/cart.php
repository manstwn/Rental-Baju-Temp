<?php
require_once __DIR__ . '/../inc/auth.php';

// Handle Remove
if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    setFlash('cart', 'Item dihapus dari keranjang.', 'info');
    redirect('/cart.php');
}

// Fetch Cart Details
$cartItems = [];
$totalDailyPrice = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    if (!empty($ids)) {
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM clothes WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();

        foreach ($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $product['qty'] = $qty;
            $product['subtotal'] = $qty * $product['price_per_day'];
            $cartItems[] = $product;
            $totalDailyPrice += $product['subtotal'];
        }
    }
}

require_once __DIR__ . '/../inc/header.php';
?>

<h1 class="mb-4">Keranjang Belanja</h1>

<?php if (empty($cartItems)): ?>
    <div class="alert alert-info py-5 text-center">
        <h4>Keranjang Anda kosong.</h4>
        <a href="browse.php" class="btn btn-primary mt-3">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga / Hari</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal / Hari</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span>
                                                    <?php echo h($item['name']); ?>
                                                </span>
                                                <span class="badge bg-secondary ms-2">
                                                    <?php echo h($item['size']); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo formatRupiah($item['price_per_day']); ?>
                                        </td>
                                        <td>
                                            <?php echo $item['qty']; ?>
                                        </td>
                                        <td>
                                            <?php echo formatRupiah($item['subtotal']); ?>
                                        </td>
                                        <td>
                                            <a href="cart.php?remove=<?php echo $item['id']; ?>"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Hapus item ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <a href="browse.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Lanjut
                    Belanja</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total per Hari</span>
                        <span class="fw-bold">
                            <?php echo formatRupiah($totalDailyPrice); ?>
                        </span>
                    </div>
                    <div class="alert alert-info small">
                        Total berjalan berdasarkan tarif harian. Harga akhir tergantung durasi sewa yang dihitung saat
                        checkout.
                    </div>
                    <a href="checkout.php" class="btn btn-success w-100 btn-lg">Lanjut ke Pembayaran</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>