<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM clothes WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    setFlash('admin', 'Item not found.', 'danger');
    redirect('/../admin/clothes_list.php');
}

// Fetch Categories
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $price = $_POST['price_per_day'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    $imagePath = $item['image_path']; // Default to existing

    // Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);

        $fileName = md5(time() . $_FILES['image']['name']) . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = $fileName;
        }
    }

    $stmt = $pdo->prepare("UPDATE clothes SET name=?, category_id=?, description=?, size=?, price_per_day=?, stock=?, status=?, image_path=? WHERE id=?");
    $stmt->execute([$name, $category_id, $description, $size, $price, $stock, $status, $imagePath, $id]);

    setFlash('admin', 'Product updated successfully.', 'success');
    redirect('/../admin/clothes_list.php');
}

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Edit Item:
                <?php echo h($item['name']); ?>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo h($item['name']); ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $item['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo h($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                            rows="3"><?php echo h($item['description']); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Size</label>
                            <input type="text" name="size" class="form-control" value="<?php echo h($item['size']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $item['stock']; ?>"
                                min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price / Day</label>
                            <input type="number" name="price_per_day" class="form-control"
                                value="<?php echo $item['price_per_day']; ?>" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" <?php echo $item['status'] == 'available' ? 'selected' : ''; ?>>
                                Available</option>
                            <option value="unavailable" <?php echo $item['status'] == 'unavailable' ? 'selected' : ''; ?>>
                                Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image (Leave empty to keep current)</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($item['image_path']): ?>
                            <div class="mt-2">
                                <img src="<?php echo h($item['image_path']); ?>" alt="Current" style="height: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="clothes_list.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>