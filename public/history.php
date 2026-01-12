<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch user's rentals
$stmt = $pdo->prepare("
    SELECT r.*, 
           (SELECT COUNT(*) FROM rental_items WHERE rental_id = r.id) as item_count,
           p.status as payment_status
    FROM rentals r 
    LEFT JOIN payments p ON p.rental_id = r.id
    WHERE r.user_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$rentals = $stmt->fetchAll();
?>

<?php require_once __DIR__ . '/../inc/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Riwayat Sewa Saya</h2>

        <?php if (empty($rentals)): ?>
            <div class="alert alert-info">
                Anda belum melakukan penyewaan. <a href="browse.php">Mulai menjelajah!</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Periode Sewa</th>
                            <th>Item</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rentals as $rental): ?>
                            <tr>
                                <td>#
                                    <?php echo $rental['id']; ?>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($rental['created_at'])); ?>
                                </td>
                                <td>
                                    <?php echo date('M d', strtotime($rental['start_date'])); ?> -
                                    <?php echo date('M d, Y', strtotime($rental['end_date'])); ?>
                                </td>
                                <td>
                                    <?php echo $rental['item_count']; ?> item
                                </td>
                                <td>
                                    <?php echo formatRupiah($rental['total_price']); ?>
                                </td>
                                <td>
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
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <?php echo ucfirst($rental['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($rental['payment_status']): ?>
                                        <?php
                                        $payClass = match ($rental['payment_status']) {
                                            'waiting' => 'text-warning',
                                            'verified' => 'text-success fw-bold',
                                            'rejected' => 'text-danger fw-bold',
                                            default => 'text-muted'
                                        };
                                        ?>
                                        <span class="<?php echo $payClass; ?>">
                                            <?php echo ucfirst($rental['payment_status']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="order_detail.php?id=<?php echo $rental['id']; ?>"
                                        class="btn btn-sm btn-outline-primary">Lihat</a>
                                    <?php if (!$rental['payment_status'] || $rental['payment_status'] === 'rejected'): ?>
                                        <a href="confirm_payment.php?id=<?php echo $rental['id']; ?>"
                                            class="btn btn-sm btn-success">Bayar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>