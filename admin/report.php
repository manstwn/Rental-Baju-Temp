<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();
require_once __DIR__ . '/../inc/header.php';

// Filter inputs
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

// Build Query
$sql = "
    SELECT 
        r.id,
        u.name as user_name,
        r.start_date,
        r.end_date,
        r.total_price,
        r.status,
        GROUP_CONCAT(CONCAT(ri.quantity, ' x ', c.name) SEPARATOR '|||') as item_details
    FROM rentals r
    JOIN users u ON r.user_id = u.id
    JOIN rental_items ri ON r.id = ri.rental_id
    JOIN clothes c ON ri.clothes_id = c.id
";

$params = [];
$conditions = [];

// Apply Filtering
if ($startDate) {
    $conditions[] = "r.created_at >= ?";
    $params[] = $startDate . ' 00:00:00';
}
if ($endDate) {
    $conditions[] = "r.created_at <= ?";
    $params[] = $endDate . ' 23:59:59';
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " GROUP BY r.id ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll();

// Calculate Grand Total for the view
$grandTotal = 0;
foreach ($reports as $row) {
    $grandTotal += $row['total_price'];
}
?>

<div>
    <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Dashboard</a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <h1>Rental Data Report</h1>
</div>

<!-- Filter Form -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Start Date (Order Date)</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo h($startDate); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo h($endDate); ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="report.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items Rented</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th class="text-end">Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No data found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $row): ?>
                            <tr>
                                <td>#
                                    <?php echo $row['id']; ?>
                                </td>
                                <td>
                                    <?php echo h($row['user_name']); ?>
                                </td>
                                <td>
                                    <?php
                                    $items = explode('|||', $row['item_details']);
                                    foreach ($items as $item): ?>
                                        <div><?php echo h($item); ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php echo date('d M Y', strtotime($row['start_date'])); ?>
                                </td>
                                <td>
                                    <?php echo date('d M Y', strtotime($row['end_date'])); ?>
                                </td>
                                <td class="text-end fw-bold">
                                    <?php echo formatRupiah($row['total_price']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-dark">
                            <td colspan="5" class="text-end fw-bold">Grand Total Of All Transactions</td>
                            <td class="text-end fw-bold">
                                <?php echo formatRupiah($grandTotal); ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>