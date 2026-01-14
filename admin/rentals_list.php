<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Handle Actions


// Fetch Rentals with latest Payment info
// We use a subquery or strict join if we assume 1 payment per rental, but usually LEFT JOIN is safer.
// If multiple payments exist, we ideally want the latest one.
$stmt = $pdo->query("
    SELECT r.*, 
           u.name as user_name, u.email as user_email,
           p.id as payment_id, p.status as payment_status, p.proof_image, p.amount as payment_amount, p.uploaded_at as payment_date
    FROM rentals r 
    JOIN users u ON r.user_id = u.id 
    LEFT JOIN payments p ON p.rental_id = r.id AND p.id = (
        SELECT MAX(id) FROM payments WHERE rental_id = r.id
    )
    ORDER BY r.created_at DESC
");
$rentals = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div>
    <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Dashboard</a>
</div>

<h1>Manage Rentals & Payments</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>User</th>
                        <th>Dates</th>
                        <th>Payment Status</th>
                        <th>Rental Status</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentals as $rental): ?>
                        <tr>
                            <!-- Order ID -->
                            <td>
                                <strong>#<?php echo $rental['id']; ?></strong>
                            </td>

                            <!-- User Info -->
                            <td>
                                <div class="fw-bold"><?php echo h($rental['user_name']); ?></div>
                                <small class="text-muted"><?php echo h($rental['user_email']); ?></small>
                            </td>

                            <!-- Dates -->
                            <td>
                                <small class="d-block text-muted">Start: <?php echo $rental['start_date']; ?></small>
                                <small class="d-block text-muted">End: &nbsp; <?php echo $rental['end_date']; ?></small>
                            </td>

                            <!-- Payment Status -->
                            <td>
                                <?php if ($rental['payment_status']): ?>
                                    <?php
                                    $payBadge = match ($rental['payment_status']) {
                                        'waiting' => 'bg-warning text-dark',
                                        'verified' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?php echo $payBadge; ?>">
                                        <?php echo ucfirst($rental['payment_status']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Unpaid</span>
                                <?php endif; ?>
                            </td>

                            <!-- Rental Status -->
                            <td>
                                <?php
                                $rentalBadge = match ($rental['status']) {
                                    'pending' => 'bg-warning text-dark',
                                    'confirmed' => 'bg-primary',
                                    'ongoing' => 'bg-info',
                                    'returned' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?php echo $rentalBadge; ?>">
                                    <?php echo ucfirst($rental['status']); ?>
                                </span>
                            </td>

                            <!-- Item Total -->
                            <td>
                                <div class="fw-bold text-success"><?php echo formatRupiah($rental['total_price']); ?></div>
                            </td>

                            <!-- Actions -->
                            <td>
                                <a href="rental_detail.php?id=<?php echo $rental['id']; ?>"
                                    class="btn btn-sm btn-outline-primary">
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