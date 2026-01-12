<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();

$rentalId = $_GET['id'] ?? 0;
if (!$rentalId) {
    redirect('/history.php');
}

// Fetch Rental Details & Verify Ownership
$stmt = $pdo->prepare("
    SELECT r.*, 
           p.id as payment_id, p.status as payment_status, p.proof_image, p.uploaded_at
    FROM rentals r 
    LEFT JOIN payments p ON p.rental_id = r.id
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->execute([$rentalId, $_SESSION['user_id']]);
$rental = $stmt->fetch();

if (!$rental) {
    setFlash('error', 'Pesanan tidak ditemukan.', 'danger');
    redirect('/history.php');
}

// Fetch Rental Items
$itemsStmt = $pdo->prepare("
    SELECT ri.*, c.name as cloth_name, c.image_path 
    FROM rental_items ri 
    JOIN clothes c ON ri.clothes_id = c.id 
    WHERE ri.rental_id = ?
");
$itemsStmt->execute([$rentalId]);
$items = $itemsStmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row">
    <div class="col-md-12 mb-3">
        <a href="history.php" class="btn btn-outline-secondary">&larr; Kembali ke Riwayat</a>
    </div>
</div>

<div class="row">
    <!-- Order Details -->
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pesanan #
                    <?php echo $rental['id']; ?>
                </h5>
                <span class="text-muted">
                    <?php echo date('d M Y, H:i', strtotime($rental['created_at'])); ?>
                </span>
            </div>
            <div class="card-body">
                <!-- Statuses -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Status Pesanan</h6>
                        <?php
                        $statusClass = match ($rental['status']) {
                            'pending' => 'bg-warning text-dark',
                            'confirmed' => 'bg-primary',
                            'ongoing' => 'bg-info text-dark',
                            'returned' => 'bg-success',
                            'cancelled' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                        ?>
                        <span class="badge <?php echo $statusClass; ?> fs-6">
                            <?php echo ucfirst($rental['status']); ?>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <h6>Status Pembayaran</h6>
                        <?php if ($rental['payment_status']): ?>
                            <?php
                            $payClass = match ($rental['payment_status']) {
                                'waiting' => 'bg-warning text-dark',
                                'verified' => 'bg-success',
                                'rejected' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?php echo $payClass; ?> fs-6">
                                <?php echo ucfirst($rental['payment_status']); ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary fs-6">Belum Bayar</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <!-- Rental Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-secondary">Periode Sewa</h6>
                        <p class="mb-0">
                            <?php echo date('d M Y', strtotime($rental['start_date'])); ?>
                            &rarr;
                            <?php echo date('d M Y', strtotime($rental['end_date'])); ?>
                            <?php
                            $s = new DateTime($rental['start_date']);
                            $e = new DateTime($rental['end_date']);
                            $d = $s->diff($e)->days + 1;
                            echo " ($d hari)";
                            ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-secondary">Metode Pengiriman</h6>
                        <p class="mb-1 text-capitalize fw-bold">
                            <?php echo h($rental['delivery_method']); ?>
                        </p>
                        <?php if ($rental['delivery_method'] === 'delivery'): ?>
                            <p class="small text-muted mb-0">
                                <?php echo nl2br(h($rental['delivery_address'])); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Items -->
                <h6 class="text-secondary mt-4">Item Dipesan</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Item</th>
                                <th class="text-center">Jml</th>
                                <th class="text-end">Harga/Hari</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <?php echo h($item['cloth_name']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo $item['quantity']; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php echo formatRupiah($item['price_per_day']); ?>
                                    </td>
                                    <td class="text-end">
                                        <?php echo formatRupiah($item['quantity'] * $item['price_per_day'] * $d); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-primary fw-bold">
                                <td colspan="3" class="text-end">Total Akhir</td>
                                <td class="text-end">
                                    <?php echo formatRupiah($rental['total_price']); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if (!$rental['payment_status'] || $rental['payment_status'] === 'rejected'): ?>
                <div class="card-footer bg-white">
                    <a href="confirm_payment.php?id=<?php echo $rental['id']; ?>" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-credit-card"></i> Bayar Sekarang / Unggah Bukti
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Payment Proof Side (if exists) -->
    <?php if ($rental['proof_image']): ?>
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Bukti Pembayaran</h5>
                </div>
                <div class="card-body text-center">
                    <img src="<?php echo BASE_URL . '/uploads/' . h($rental['proof_image']); ?>"
                        class="img-fluid rounded border mb-3" alt="Proof">
                    <br>
                    <a href="<?php echo BASE_URL . '/uploads/' . h($rental['proof_image']); ?>" target="_blank"
                        class="btn btn-sm btn-outline-primary">Lihat Ukuran Penuh</a>
                    <div class="text-muted mt-2 small">
                        Diunggah:
                        <?php echo date('d M Y H:i', strtotime($rental['uploaded_at'])); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>