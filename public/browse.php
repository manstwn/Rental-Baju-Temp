<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/header.php';

// Fetch Categories
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

// Fetch Products with optional Filtering
$where = "WHERE status = 'available'";
$params = [];

if (isset($_GET['category']) && is_numeric($_GET['category'])) {
    $where .= " AND category_id = ?";
    $params[] = $_GET['category'];
}

$sql = "SELECT c.*, cat.name as category_name 
        FROM clothes c 
        LEFT JOIN categories cat ON c.category_id = cat.id 
        $where 
        ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3 mb-4">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">Kategori</div>
            <div class="list-group list-group-flush">
                <a href="browse.php"
                    class="list-group-item list-group-item-action <?php echo !isset($_GET['category']) ? 'active' : ''; ?>">Semua
                    Kategori</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="browse.php?category=<?php echo $cat['id']; ?>"
                        class="list-group-item list-group-item-action <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : ''; ?>">
                        <?php echo h($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="col-md-9">
        <h2 class="mb-4">
            <?php
            if (isset($_GET['category'])) {
                $foundCat = array_filter($categories, function ($c) {
                    return $c['id'] == $_GET['category'];
                });
                echo empty($foundCat) ? 'Semua Produk' : h(reset($foundCat)['name']);
            } else {
                echo 'Semua Produk';
            }
            ?>
        </h2>

        <?php if (count($products) > 0): ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card card-product h-100">
                            <?php
                            $image = 'https://via.placeholder.com/300x400?text=' . urlencode($product['name']);
                            if (!empty($product['image_path'])) {
                                $image = BASE_URL . '/uploads/' . h($product['image_path']);
                            }
                            ?>
                            <img src="<?php echo $image; ?>" class="card-img-top" alt="<?php echo h($product['name']); ?>"
                                style="height: 250px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <?php echo h($product['name']); ?>
                                </h5>
                                <p class="card-text small text-muted mb-1">
                                    <?php echo h($product['category_name'] ?? 'Tak Berkategori'); ?>
                                </p>
                                <p class="card-text">
                                    <?php echo mb_strimwidth(h($product['description']), 0, 80, "..."); ?>
                                </p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary">
                                            <?php echo h($product['size'] ?? 'Satu Ukuran'); ?>
                                        </span>
                                        <span class="h5 mb-0 text-primary">
                                            <?php echo formatRupiah($product['price_per_day']); ?>
                                        </span>
                                    </div>
                                    <a href="view_cloth.php?id=<?php echo $product['id']; ?>"
                                        class="btn btn-primary w-100">Lihat
                                        Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Tidak ada produk ditemukan dalam kategori ini.</div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>