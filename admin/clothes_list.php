<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM clothes WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    setFlash('admin', 'Item deleted successfully.', 'success');
    redirect('/../admin/clothes_list.php');
}

// Fetch All Clothes
$stmt = $pdo->query("SELECT c.*, cat.name as category_name FROM clothes c LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC");
$clothes = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div>
    <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Dashboard</a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Clothes Inventory</h1>
    <a href="clothes_add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add New Item</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Price/Day</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clothes as $item): ?>
                        <tr>
                            <td>
                                <?php echo $item['id']; ?>
                            </td>
                            <td>
                                <?php if ($item['image_path']): ?>
                                    <img src="<?php echo BASE_URL . '/uploads/' . h($item['image_path']); ?>" alt="img"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                    <span class="text-muted">No Img</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo h($item['name']); ?>
                            </td>
                            <td>
                                <?php echo h($item['category_name']); ?>
                            </td>
                            <td>
                                <?php echo h($item['size']); ?>
                            </td>
                            <td>
                                <?php echo formatRupiah($item['price_per_day']); ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $item['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo $item['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="clothes_edit.php?id=<?php echo $item['id']; ?>"
                                    class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <form method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                            class="bi bi-trash"></i></button>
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