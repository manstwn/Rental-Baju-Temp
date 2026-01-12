<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rental_id']) && isset($_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE rentals SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['rental_id']]);
    setFlash('admin', 'Rental status updated.', 'success');
    redirect('/../admin/rentals_list.php');
}

// Fetch Rentals
$stmt = $pdo->query("SELECT r.*, u.name as user_name, u.email as user_email 
                     FROM rentals r 
                     JOIN users u ON r.user_id = u.id 
                     ORDER BY r.created_at DESC");
$rentals = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<h1>Rental Orders</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Dates</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentals as $rental): ?>
                        <tr>
                            <td>#
                                <?php echo $rental['id']; ?>
                            </td>
                            <td>
                                <div>
                                    <?php echo h($rental['user_name']); ?>
                                </div>
                                <small class="text-muted">
                                    <?php echo h($rental['user_email']); ?>
                                </small>
                            </td>
                            <td>
                                <?php echo $rental['start_date']; ?> <i class="bi bi-arrow-right-short"></i>
                                <?php echo $rental['end_date']; ?>
                            </td>
                            <td>
                                <?php echo formatRupiah($rental['total_price']); ?>
                            </td>
                            <td>
                                <?php
                                $badgeClass = match ($rental['status']) {
                                    'pending' => 'bg-warning text-dark',
                                    'confirmed' => 'bg-primary',
                                    'ongoing' => 'bg-info',
                                    'returned' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>">
                                    <?php echo ucfirst($rental['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                    <select name="status" class="form-select form-select-sm me-2" style="width: auto;">
                                        <option value="pending" <?php echo $rental['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $rental['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="ongoing" <?php echo $rental['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                        <option value="returned" <?php echo $rental['status'] === 'returned' ? 'selected' : ''; ?>>Returned</option>
                                        <option value="cancelled" <?php echo $rental['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-dark">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>