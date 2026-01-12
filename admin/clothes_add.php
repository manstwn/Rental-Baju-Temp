<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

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

    // Image Upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Should upload to public/uploads or similar. 
        // Since I put uploads outside, I need a flexible way. 
        // Let's assume for this MVP we upload to public/assets/uploads for direct serving
        // Or use the previous logic but I need a serve script.
        // Let's use Base64 for extremely simple 'get it working' or just public folder.
        // Plan said 'uploads' outside. Let's stick to public/uploads for simplicity in MVP.
        // Wait, I created 'uploads' in root.
        // I'll change it to public/uploads just to make life easier for NO FRAMEWORK simple serving.
        // I'll create the directory here.

        $uploadDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);

        $fileName = md5(time() . $_FILES['image']['name']) . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $imagePath = $fileName;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO clothes (name, category_id, description, size, price_per_day, stock, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'available')");
    $stmt->execute([$name, $category_id, $description, $size, $price, $stock, $imagePath]);

    setFlash('admin', 'Product added successfully.', 'success');
    redirect('/../admin/clothes_list.php');
}

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Add New Item</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo h($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Size</label>
                            <input type="text" name="size" class="form-control" placeholder="e.g. M, L, XL">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="1" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price / Day</label>
                            <input type="number" name="price_per_day" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="clothes_list.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>