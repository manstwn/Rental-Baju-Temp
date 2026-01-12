<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Handle Delete
if (isset($_POST['delete_id'])) {
    // Check if category is used
    $check = $pdo->prepare("SELECT COUNT(*) FROM clothes WHERE category_id = ?");
    $check->execute([$_POST['delete_id']]);
    if ($check->fetchColumn() > 0) {
        setFlash('admin', 'Cannot delete category because it contains items.', 'danger');
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        setFlash('admin', 'Category deleted successfully.', 'success');
    }
    redirect('/../admin/categories_list.php');
}

// Fetch All Categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Manage Categories</h1>
    <a href="categories_add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add New Category</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <?php echo $cat['id']; ?>
                            </td>
                            <td>
                                <?php echo h($cat['name']); ?>
                            </td>
                            <td>
                                <?php echo h($cat['description']); ?>
                            </td>
                            <td>
                                <a href="categories_edit.php?id=<?php echo $cat['id']; ?>"
                                    class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <form method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $cat['id']; ?>">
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

<div class="mt-3">
    <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Dashboard</a>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>