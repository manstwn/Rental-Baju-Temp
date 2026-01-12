<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Handle Verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentId = $_POST['payment_id'];
    $rentalId = $_POST['rental_id'];
    $action = $_POST['action']; // verify or reject

    if ($action === 'verify') {
        $pdo->prepare("UPDATE payments SET status = 'verified', confirmed_at = NOW() WHERE id = ?")->execute([$paymentId]);
        $pdo->prepare("UPDATE rentals SET status = 'confirmed' WHERE id = ?")->execute([$rentalId]);
        setFlash('admin', 'Payment verified and order confirmed.', 'success');
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE payments SET status = 'rejected' WHERE id = ?")->execute([$paymentId]);
        // Optionally cancel rental
        // $pdo->prepare("UPDATE rentals SET status = 'cancelled' WHERE id = ?")->execute([$rentalId]);
        setFlash('admin', 'Payment rejected.', 'warning');
    }

    redirect('/../admin/payments_list.php');
}

$stmt = $pdo->query("SELECT p.*, r.total_price, r.status as rental_status, u.name as user_name 
                     FROM payments p 
                     JOIN rentals r ON p.rental_id = r.id 
                     JOIN users u ON r.user_id = u.id 
                     ORDER BY p.uploaded_at DESC");
$payments = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<h1>Payment Confirmations</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>User</th>
                        <th>Order #</th>
                        <th>Amount</th>

                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $pay): ?>
                        <tr>
                            <td>
                                <?php echo date('d M Y H:i', strtotime($pay['uploaded_at'])); ?>
                            </td>
                            <td>
                                <?php echo h($pay['user_name']); ?>
                            </td>
                            <td>#
                                <?php echo $pay['rental_id']; ?>
                            </td>
                            <td>
                                <?php echo formatRupiah($pay['amount']); ?>
                            </td>

                            <td>
                                <span
                                    class="badge <?php echo $pay['status'] === 'verified' ? 'bg-success' : ($pay['status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                                    <?php echo ucfirst($pay['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="payment_detail.php?id=<?php echo $pay['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>