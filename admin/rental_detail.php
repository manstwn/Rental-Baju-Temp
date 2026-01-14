<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

$rentalId = $_GET['id'] ?? 0;
if (!$rentalId) {
    redirect('/../admin/rentals_list.php');
}

// Handle Payment Verification/Rejection from Detail Page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verify_payment']) && isset($_POST['payment_id'])) {
        $paymentId = $_POST['payment_id'];
        $pdo->prepare("UPDATE payments SET status = 'verified', confirmed_at = NOW() WHERE id = ?")->execute([$paymentId]);
        $pdo->prepare("UPDATE rentals SET status = 'confirmed' WHERE id = ?")->execute([$rentalId]);
        setFlash('admin', 'Payment verified and order confirmed.', 'success');
        redirect('/../admin/rental_detail.php?id=' . $rentalId);
    } elseif (isset($_POST['reject_payment']) && isset($_POST['payment_id'])) {
        $paymentId = $_POST['payment_id'];
        $pdo->prepare("UPDATE payments SET status = 'rejected' WHERE id = ?")->execute([$paymentId]);
        setFlash('admin', 'Payment rejected.', 'danger');
        redirect('/../admin/rental_detail.php?id=' . $rentalId);
    }

    // Handle Rental Status Update
    if (isset($_POST['update_status']) && isset($_POST['status'])) {
        $stmt = $pdo->prepare("UPDATE rentals SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $rentalId]);
        setFlash('admin', 'Rental status updated.', 'success');
        redirect('/../admin/rental_detail.php?id=' . $rentalId);
    }
}

// Fetch Rental Details with Payment Info
$stmt = $pdo->prepare("
    SELECT r.*, 
           u.name as user_name, u.email as user_email, u.phone as user_phone,
           p.id as payment_id, p.status as payment_status, p.proof_image, p.amount as payment_amount, p.uploaded_at as payment_date
    FROM rentals r 
    JOIN users u ON r.user_id = u.id 
    LEFT JOIN payments p ON p.rental_id = r.id AND p.id = (
        SELECT MAX(id) FROM payments WHERE rental_id = r.id
    )
    WHERE r.id = ?
");
$stmt->execute([$rentalId]);
$rental = $stmt->fetch();

if (!$rental) {
    redirect('rentals_list.php');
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
        <a href="rentals_list.php" class="btn btn-outline-secondary">&larr; Back to Rentals</a>
    </div>
</div>

<div class="row">
    <!-- Payment Proof & Status -->
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Payment Info</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($rental['proof_image']): ?>
                    <img src="<?php echo BASE_URL . '/uploads/' . h($rental['proof_image']); ?>"
                        class="img-fluid rounded border mb-3" style="max-height: 400px;" alt="Proof">
                    <br>
                    <a href="<?php echo BASE_URL . '/uploads/' . h($rental['proof_image']); ?>" target="_blank"
                        class="btn btn-sm btn-outline-primary">Open Full Size</a>
                <?php else: ?>
                    <div class="alert alert-warning">No payment proof uploaded.</div>
                <?php endif; ?>

                <div class="mt-3">
                    <?php if ($rental['payment_status']): ?>
                        <strong>Status:</strong>
                        <span
                            class="badge <?php echo $rental['payment_status'] === 'verified' ? 'bg-success' : ($rental['payment_status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                            <?php echo ucfirst($rental['payment_status']); ?>
                        </span>
                        <div class="text-muted small mt-1">
                            Uploaded:
                            <?php echo date('d M Y H:i', strtotime($rental['payment_date'])); ?>
                        </div>
                    <?php else: ?>
                        <span class="badge bg-secondary">Unpaid</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($rental['payment_status'] === 'waiting'): ?>
                <div class="card-footer">
                    <form method="POST" class="d-grid gap-2">
                        <input type="hidden" name="payment_id" value="<?php echo $rental['payment_id']; ?>">
                        <button type="submit" name="verify_payment" value="1" class="btn btn-success"
                            onclick="return confirm('Verify payment?');">
                            <i class="bi bi-check-circle"></i> Verify
                        </button>
                        <button type="submit" name="reject_payment" value="1" class="btn btn-danger"
                            onclick="return confirm('Reject payment?');">
                            <i class="bi bi-x-circle"></i> Reject
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>


    </div>

    <!-- Order Details -->
    <div class="col-md-8">
        <!-- Rental Status (Moved Here) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Rental Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" class="d-flex align-items-center">
                    <input type="hidden" name="update_status" value="1">
                    <select name="status" class="form-select me-2">
                        <option value="pending" <?php echo $rental['status'] === 'pending' ? 'selected' : ''; ?>>Pending
                        </option>
                        <option value="confirmed" <?php echo $rental['status'] === 'confirmed' ? 'selected' : ''; ?>>
                            Confirmed</option>
                        <option value="ongoing" <?php echo $rental['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing
                        </option>
                        <option value="returned" <?php echo $rental['status'] === 'returned' ? 'selected' : ''; ?>>
                            Returned</option>
                        <option value="cancelled" <?php echo $rental['status'] === 'cancelled' ? 'selected' : ''; ?>>
                            Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order Details #
                    <?php echo $rental['id']; ?>
                </h5>
                <span class="text-muted">
                    <?php echo date('d M Y, H:i', strtotime($rental['created_at'])); ?>
                </span>
            </div>
            <div class="card-body">
                <!-- User Info -->
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="text-secondary">Customer</h6>
                        <p class="mb-1 fw-bold">
                            <?php echo h($rental['user_name']); ?>
                        </p>
                        <p class="mb-1"><a href="mailto:<?php echo h($rental['user_email']); ?>">
                                <?php echo h($rental['user_email']); ?>
                            </a></p>
                        <p class="mb-0"><i class="bi bi-telephone"></i>
                            <?php echo h($rental['user_phone']); ?>
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-secondary">Delivery</h6>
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

                <hr>

                <!-- Rental Period -->
                <div class="mb-4">
                    <h6 class="text-secondary">Rental Period</h6>
                    <p class="mb-0">
                        <?php echo date('d M Y', strtotime($rental['start_date'])); ?>
                        &rarr;
                        <?php echo date('d M Y', strtotime($rental['end_date'])); ?>
                        <?php
                        $s = new DateTime($rental['start_date']);
                        $e = new DateTime($rental['end_date']);
                        $d = $s->diff($e)->days + 1;
                        echo " <span class='text-muted'>($d days)</span>";
                        ?>
                    </p>
                </div>

                <!-- Items -->
                <h6 class="text-secondary">Items Ordered</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Item Name</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price/Day</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?php echo BASE_URL . '/uploads/' . h($item['image_path']); ?>"
                                                    style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;"
                                                    class="rounded">
                                            <?php endif; ?>
                                            <?php echo h($item['cloth_name']); ?>
                                        </div>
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
                                <td colspan="3" class="text-end">Grand Total</td>
                                <td class="text-end">
                                    <?php echo formatRupiah($rental['total_price']); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>