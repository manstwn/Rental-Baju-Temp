<?php
require_once __DIR__ . '/../inc/auth.php';

requireLogin();

// Empty Cart Check
if (empty($_SESSION['cart'])) {
    redirect('/cart.php');
}

// Fetch Cart Data for Calculation
$cartItems = [];
$totalDailyPrice = 0;
$ids = array_keys($_SESSION['cart']);

// Fetch User Info
$userStmt = $pdo->prepare("SELECT name, phone FROM users WHERE id = ?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();

if (!empty($ids)) {
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM clothes WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    // Check Stock again just in case
    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        if ($qty > $product['stock']) {
            setFlash('cart', 'Maaf, stok ' . h($product['name']) . ' telah berubah. Harap sesuaikan keranjang.', 'warning');
            redirect('/cart.php');
        }
        $product['qty'] = $qty;
        $cartItems[] = $product;
        $totalDailyPrice += ($qty * $product['price_per_day']);
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    $deliveryMethod = $_POST['delivery_method'] ?? 'pickup';
    $deliveryAddress = trim($_POST['delivery_address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $agreeTos = isset($_POST['agree_tos']);

    if (empty($startDate) || empty($endDate)) {
        $error = 'Harap pilih tanggal mulai dan selesai.';
    } elseif (empty($phone)) {
        $error = 'Nomor telepon wajib diisi.';
    } elseif ($endDate < $startDate) {
        $error = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
    } elseif ($deliveryMethod === 'delivery' && empty($deliveryAddress)) {
        $error = 'Harap berikan alamat pengiriman.';
    } elseif (!$agreeTos) {
        $error = 'Anda harus menyetujui Syarat & Ketentuan.';
    } else {
        // Calculate Days
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $diff = $start->diff($end);
        $days = $diff->days + 1; // Include start day

        $totalPrice = $totalDailyPrice * $days;

        // DB Transaction
        try {
            $pdo->beginTransaction();

            // Update User Phone if changed
            if ($phone !== $user['phone']) {
                $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?")->execute([$phone, $_SESSION['user_id']]);
            }

            // Create Rental
            $stmt = $pdo->prepare("INSERT INTO rentals (user_id, start_date, end_date, total_price, status, delivery_method, delivery_address) VALUES (?, ?, ?, ?, 'pending', ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $startDate, $endDate, $totalPrice, $deliveryMethod, $deliveryAddress]);
            $rentalId = $pdo->lastInsertId();

            // Create Rental Items & Update Stock
            $itemStmt = $pdo->prepare("INSERT INTO rental_items (rental_id, clothes_id, quantity, price_per_day) VALUES (?, ?, ?, ?)");
            $stockStmt = $pdo->prepare("UPDATE clothes SET stock = stock - ? WHERE id = ?");

            foreach ($cartItems as $item) {
                $itemStmt->execute([$rentalId, $item['id'], $item['qty'], $item['price_per_day']]);
                $stockStmt->execute([$item['qty'], $item['id']]);
            }

            $pdo->commit();

            // Clear Cart
            unset($_SESSION['cart']);

            setFlash('order', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran.', 'success');
            redirect('/confirm_payment.php?id=' . $rentalId);

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Pesanan gagal: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../inc/header.php';
?>

<h1 class="mb-4">Pembayaran</h1>

<div class="row">
    <div class="col-md-7">
        <!-- Details Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Detail Sewa</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo h($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="checkoutForm">
                    <!-- Dates -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date"
                                min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="end_date" name="end_date"
                                min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="mt-4">
                        <h5 class="mb-3">Informasi Kontak</h5>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" value="<?php echo h($user['name']); ?>" readonly
                                disabled>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                value="<?php echo h($user['phone']); ?>" required>
                        </div>
                    </div>

                    <!-- Delivery Options -->
                    <div class="mt-4">
                        <h5 class="mb-3">Metode Pengiriman</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery_method" id="pickup"
                                value="pickup" checked>
                            <label class="form-check-label" for="pickup">
                                Ambil di Toko (Gratis)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery_method" id="delivery"
                                value="delivery">
                            <label class="form-check-label" for="delivery">
                                Pengiriman ke Rumah
                            </label>
                        </div>

                        <div class="mt-3 d-none" id="addressField">
                            <label for="delivery_address" class="form-label">Alamat Pengiriman</label>
                            <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3"
                                placeholder="Masukkan alamat lengkap..."></textarea>
                        </div>
                    </div>

                    <!-- TOS -->
                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agree_tos" name="agree_tos" required>
                            <label class="form-check-label" for="agree_tos">
                                Saya setuju dengan <a href="tos.php" target="_blank">Syarat & Ketentuan</a>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Items Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Item</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($cartItems as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="my-0">
                                <?php echo h($item['name']); ?>
                            </h6>
                            <small class="text-muted">Qty:
                                <?php echo $item['qty']; ?> x 
                                <?php echo formatRupiah($item['price_per_day']); ?>
                            </small>
                        </div>
                        <span class="text-muted">
                            <?php echo formatRupiah($item['qty'] * $item['price_per_day']); ?>/day
                        </span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Total Harian</span>
                    <strong>
                        <?php echo formatRupiah($totalDailyPrice); ?>
                    </strong>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-primary mb-3">
            <div class="card-body">
                <h5 class="card-title text-primary">Estimasi Total</h5>
                <p class="card-text">Pilih tanggal untuk menghitung harga akhir.</p>
                <div id="priceCalculation" class="d-none mt-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Durasi:</span>
                        <span id="dayCount">0 hari</span>
                    </div>
                    <div class="d-flex justify-content-between fs-4 fw-bold">
                        <span>Total Akhir:</span>
                        <span id="grandTotal">Rp. 0</span>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0">
                <button type="submit" form="checkoutForm" class="btn btn-primary w-100 btn-lg">Buat Pesanan</button>
            </div>
        </div>
    </div>
</div>

<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const displayDiv = document.getElementById('priceCalculation');
    const dayCountSpan = document.getElementById('dayCount');
    const grandTotalSpan = document.getElementById('grandTotal');
    const dailyTotal = <?php echo $totalDailyPrice; ?>;

    function calculate() {
        const start = new Date(startDateInput.value);
        const end = new Date(endDateInput.value);

        if (startDateInput.value && endDateInput.value && start <= end) {
            const timeDiff = end.getTime() - start.getTime();
            const days = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // +1 to include start day

            dayCountSpan.textContent = days + " hari";
            grandTotalSpan.textContent = "Rp. " + (days * dailyTotal).toLocaleString('id-ID');
            displayDiv.classList.remove('d-none');
        } else {
            displayDiv.classList.add('d-none');
        }
    }

    startDateInput.addEventListener('change', calculate);
    endDateInput.addEventListener('change', calculate);

    // Delivery Toggle
    const pickupRadio = document.getElementById('pickup');
    const deliveryRadio = document.getElementById('delivery');
    const addressField = document.getElementById('addressField');
    const addressInput = document.getElementById('delivery_address');

    function toggleAddress() {
        if (deliveryRadio.checked) {
            addressField.classList.remove('d-none');
            addressInput.required = true;
        } else {
            addressField.classList.add('d-none');
            addressInput.required = false;
        }
    }

    pickupRadio.addEventListener('change', toggleAddress);
    deliveryRadio.addEventListener('change', toggleAddress);
</script>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>