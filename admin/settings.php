<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();

// Initialize defaults
$store_name = 'RentalStyle';
$whatsapp = '';
$email = '';
$address = '';
$map_link = '';
$description = '';
$tos = '';

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$settings = $stmt->fetch();

if ($settings) {
    $store_name = $settings['store_name'];
    $whatsapp = $settings['whatsapp'];
    $email = $settings['email'] ?? '';
    $address = $settings['address'];
    $map_link = $settings['map_link'];
    $description = $settings['description'];
    $tos = $settings['tos'] ?? '';
} else {
    // If no settings exist yet, create default
    $pdo->exec("INSERT INTO settings (id) VALUES (1)");
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $store_name = trim($_POST['store_name']);
    $whatsapp = trim($_POST['whatsapp']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $map_link = trim($_POST['map_link']);
    $description = trim($_POST['description']);
    $tos = trim($_POST['tos']);

    if (empty($store_name)) {
        $error = 'Store name is required.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE settings SET store_name = ?, whatsapp = ?, email = ?, address = ?, map_link = ?, description = ?, tos = ? WHERE id = 1");
            $stmt->execute([$store_name, $whatsapp, $email, $address, $map_link, $description, $tos]);
            $success = 'Settings updated successfully!';
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../inc/header.php';
?>

<div>
    <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Dashboard</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 mb-5">
        <h2 class="mb-4">Store Settings</h2>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo h($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo h($error); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="store_name" class="form-label">Store Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="store_name" name="store_name"
                            value="<?php echo h($store_name); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp" class="form-label">WhatsApp Number</label>
                        <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                            value="<?php echo h($whatsapp); ?>" placeholder="e.g. 628123456789">
                        <div class="form-text">Format: Country code + Number (no spaces or dashes)</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo h($email); ?>" placeholder="info@example.com">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address"
                            rows="3"><?php echo h($address); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="map_link" class="form-label">Google Maps Link</label>
                        <input type="url" class="form-control" id="map_link" name="map_link"
                            value="<?php echo h($map_link); ?>" placeholder="https://maps.google.com/...">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Store Description/Footer Text</label>
                        <textarea class="form-control" id="description" name="description"
                            rows="3"><?php echo h($description); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tos" class="form-label">Terms of Service</label>
                        <textarea class="form-control" id="tos" name="tos" rows="5"><?php echo h($tos); ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>