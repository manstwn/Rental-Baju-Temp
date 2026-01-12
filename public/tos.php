<?php
require_once __DIR__ . '/../inc/auth.php';

// Fetch TOS
$stmt = $pdo->query("SELECT tos FROM settings WHERE id = 1");
$settings = $stmt->fetch();
$tos = $settings['tos'] ?? 'Terms of Service not yet available.';

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Terms of Service</h2>
                <div class="tos-content p-3 border rounded bg-light" style="min-height: 300px; white-space: pre-wrap;">
                    <?php echo h($tos); ?>
                </div>
                <div class="text-center mt-4">
                    <a href="javascript:history.back()" class="btn btn-primary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>