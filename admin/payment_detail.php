<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

$paymentId = $_GET['id'] ?? 0;
if (!$paymentId) {
    redirect('/../admin/payments_list.php');
}

// Handle Verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rentalId = $_POST['rental_id'];
    $action = $_POST['action'];

    if ($action === 'verify') {
        $pdo->prepare("UPDATE payments SET status = 'verified', confirmed_at = NOW() WHERE id = ?")->execute([$paymentId]);
        $pdo->prepare("UPDATE rentals SET status = 'confirmed' WHERE id = ?")->execute([$rentalId]);
        setFlash('admin', 'Payment verified and order confirmed.', 'success');
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE payments SET status = 'rejected' WHERE id = ?")->execute([$paymentId]);
        setFlash('admin', 'Payment rejected.', 'danger'); // Changed to danger for emphasis
    }

    // Stay on page to see result
    redirect('/../admin/payment_detail.php?id=' . $paymentId);
}

// Fetch Full Details
$stmt = $pdo->prepare("
    SELECT p.*, 
           r.id as rental_id, r.start_date, r.end_date, r.total_price, r.status as rental_status, r.delivery_method, r.delivery_address, r.created_at as order_date,
           u.name as user_name, u.email as user_email, u.phone as user_phone
    FROM payments p 
    JOIN rentals r ON p.rental_id = r.id 
    JOIN users u ON r.user_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$paymentId]);
$payment = $stmt->fetch();

if (!$payment) {
    redirect('payments_list.php');
}

// Fetch Rental Items
$itemsStmt = $pdo->prepare("
    SELECT ri.*, c.name as cloth_name, c.image_path 
    FROM rental_items ri 
    JOIN clothes c ON ri.clothes_id = c.id 
    WHERE ri.rental_id = ?
");
$itemsStmt->execute([$payment['rental_id']]);
$items = $itemsStmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row">
    <div class="col-md-12 mb-3">
        <a href="payments_list.php" class="btn btn-outline-secondary">&larr; Back to List</a>
    </div>
</div>

<div class="row">
    <!-- Payment Proof & Status -->
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Payment Proof</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($payment['proof_image']): ?>
                    <img src="<?php echo BASE_URL . '/uploads/' . h($payment['proof_image']); ?>"
                        class="img-fluid rounded border mb-3" style="max-height: 500px;" alt="Proof">
                    <br>
                    <a href="<?php echo BASE_URL . '/uploads/' . h($payment['proof_image']); ?>" target="_blank"
                        class="btn btn-sm btn-outline-primary">Open Full Size</a>
                <?php else: ?>
                    <div class="alert alert-warning">No proof image uploaded.</div>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <span>Payment ID: #
                        <?php echo $payment['id']; ?>
                    </span>
                    <span
                        class="badge <?php echo $payment['status'] === 'verified' ? 'bg-success' : ($payment['status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark'); ?> fs-6">
                        <?php echo ucfirst($payment['status']); ?>
                    </span>
                </div>
            </div>
        </div>

        <?php if ($payment['status'] === 'waiting'): ?>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Take Action</h5>
                    <form method="POST" class="d-grid gap-2">
                        <input type="hidden" name="rental_id" value="<?php echo $payment['rental_id']; ?>">

                        <button type="submit" name="action" value="verify" class="btn btn-success btn-lg"
                            onclick="return confirm('Are you sure you want to VERIFY this payment?');">
                            <i class="bi bi-check-circle"></i> Verify Payment
                        </button>

                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-lg"
                            onclick="return confirm('Are you sure you want to REJECT this payment?');">
                            <i class="bi bi-x-circle"></i> Reject Payment
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Order Details -->
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order #
                    <?php echo $payment['rental_id']; ?> Details
                </h5>
                <span class="text-muted">
                    <?php echo date('d M Y, H:i', strtotime($payment['order_date'])); ?>
                </span>
            </div>
            <div class="card-body">
                <!-- User Info -->
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h6 class="text-secondary">Customer</h6>
                        <p class="mb-1 fw-bold">
                            <?php echo h($payment['user_name']); ?>
                        </p>
                        <p class="mb-1"><a href="mailto:<?php echo h($payment['user_email']); ?>">
                                <?php echo h($payment['user_email']); ?>
                            </a></p>
                        <p class="mb-0"><i class="bi bi-telephone"></i>
                            <?php echo h($payment['user_phone']); ?>
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="text-secondary">Delivery Method</h6>
                        <p class="mb-1 text-capitalize fw-bold">
                            <?php echo h($payment['delivery_method']); ?>
                        </p>
                        <?php if ($payment['delivery_method'] === 'delivery'): ?>
                            <p class="small text-muted mb-0">
                                <?php echo nl2br(h($payment['delivery_address'])); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <!-- Rental Period -->
                <div class="mb-4">
                    <h6 class="text-secondary">Rental Period</h6>
                    <p class="mb-0">
                        <?php echo date('d M Y', strtotime($payment['start_date'])); ?>
                        &rarr;
                        <?php echo date('d M Y', strtotime($payment['end_date'])); ?>
                        <!-- Calculate days safely -->
                        <?php
                        $s = new DateTime($payment['start_date']);
                        $e = new DateTime($payment['end_date']);
                        $d = $s->diff($e)->days + 1;
                        echo " ($d days)";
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
                                <td colspan="3" class="text-end">Grand Total</td>
                                <td class="text-end">
                                    <?php echo formatRupiah($payment['total_price']); ?>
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