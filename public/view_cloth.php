<?php
require_once __DIR__ . '/../inc/auth.php';

// Get Product ID
$id = $_GET['id'] ?? 0;
if (!is_numeric($id)) {
    redirect('/browse.php');
}

// Fetch Product
$stmt = $pdo->prepare("SELECT c.*, cat.name as category_name FROM clothes c LEFT JOIN categories cat ON c.category_id = cat.id WHERE c.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Produk tidak ditemukan.', 'danger');
    redirect('/browse.php');
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $qty = (int) ($_POST['quantity'] ?? 1);

    if ($qty < 1)
        $qty = 1;
    if ($qty > $product['stock'])
        $qty = $product['stock'];

    // If item already in cart, just update qty? Or replace? 
    // Let's replace for simplicity or add.
    if (isset($_SESSION['cart'][$id])) {
        // Check if total exceeds stock
        if ($_SESSION['cart'][$id] + $qty <= $product['stock']) {
            $_SESSION['cart'][$id] += $qty;
        } else {
            $_SESSION['cart'][$id] = $product['stock']; // Max out
        }
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    setFlash('cart', 'Ditambahkan ' . h($product['name']) . ' ke keranjang.', 'success');
    redirect('/browse.php'); // Or stay on page
}

require_once __DIR__ . '/../inc/header.php';
?>

<div class="card mb-3 border-0 shadow-sm">
    <div class="row g-0">
        <div class="col-md-5">
            <?php
            $image = !empty($product['image_path']) ? BASE_URL . '/uploads/' . h($product['image_path']) : 'https://via.placeholder.com/500x600?text=' . urlencode($product['name']);
            ?>
            <img src="<?php echo $image; ?>" class="img-fluid rounded-start h-100"
                style="object-fit: cover; min-height: 400px;" alt="<?php echo h($product['name']); ?>">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="browse.php">Pakaian</a></li>
                        <li class="breadcrumb-item"><a
                                href="browse.php?category=<?php echo $product['category_id']; ?>">
                                <?php echo h($product['category_name']); ?>
                            </a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo h($product['name']); ?>
                        </li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold">
                    <?php echo h($product['name']); ?>
                </h1>

                <div class="mb-3">
                    <span class="badge bg-secondary me-2">Ukuran:
                        <?php echo h($product['size']); ?>
                    </span>
                    <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo $product['stock'] > 0 ? 'Tersedia (' . $product['stock'] . ')' : 'Stok Habis'; ?>
                    </span>
                </div>

                <h3 class="text-primary fw-bold mb-4">
                    <?php echo formatRupiah($product['price_per_day']); ?> <small class="text-muted fs-6">/
                        hari</small>
                </h3>

                <p class="card-text lead">
                    <?php echo nl2br(h($product['description'])); ?>
                </p>

                <hr>

                <?php if ($product['stock'] > 0): ?>
                    <form method="POST" class="d-flex align-items-center mt-4">
                        <div class="me-3">
                            <label for="quantity" class="form-label visually-hidden">Jumlah</label>
                            <input type="number" name="quantity" id="quantity" class="form-control form-control-lg"
                                value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 100px;">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg disabled">Tidak Tersedia</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>