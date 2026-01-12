<?php
require_once __DIR__ . '/../inc/auth.php';
requireLogin();

$rentalId = $_GET['id'] ?? 0;
if (!$rentalId) {
    redirect('/index.php');
}

// Verify rental belongs to user
$stmt = $pdo->prepare("SELECT * FROM rentals WHERE id = ? AND user_id = ?");
$stmt->execute([$rentalId, $_SESSION['user_id']]);
$rental = $stmt->fetch();

if (!$rental) {
    setFlash('error', 'Pesanan sewa tidak ditemukan.', 'danger');
    redirect('/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle File Upload
    if (isset($_FILES['proof']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);

        $fileTmpPath = $_FILES['proof']['tmp_name'];
        $fileName = $_FILES['proof']['name'];
        $fileSize = $_FILES['proof']['size'];
        $fileType = $_FILES['proof']['type'];

        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Insert into Payments
                $stmt = $pdo->prepare("INSERT INTO payments (rental_id, amount, method, proof_image, status) VALUES (?, ?, ?, ?, 'waiting')");
                // Assuming full amount is paid
                $stmt->execute([$rentalId, $rental['total_price'], 'Transfer', $newFileName]);

                // Update Rental Status (Optional, maybe keep as pending until admin verifies)
                // $pdo->prepare("UPDATE rentals SET status = 'pending' WHERE id = ?")->execute([$rentalId]);

                setFlash('success', 'Bukti pembayaran berhasil diunggah! Tunggu verifikasi admin.', 'success');
                redirect('/index.php'); // Or a "My Orders" page
            } else {
                $error = 'Terjadi kesalahan saat memindahkan file ke direktori unggah.';
            }
        } else {
            $error = 'Unggah gagal. Tipe file yang diizinkan: ' . implode(',', $allowedfileExtensions);
        }
    } else {
        $error = 'Harap unggah file.';
    }
}

require_once __DIR__ . '/../inc/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0 mt-4">
            <div class="card-header bg-success text-white text-center py-4">
                <i class="bi bi-check-circle-fill display-4"></i>
                <h4 class="mt-2">Pesanan #
                    <?php echo h($rental['id']); ?> Dibuat!
                </h4>
            </div>
            <div class="card-body p-4">
                <p class="text-center lead">Silakan transfer <strong>
                        <?php echo formatRupiah($rental['total_price']); ?>
                    </strong> ke rekening di bawah ini dan unggah buktinya.</p>

                <div class="alert alert-light border text-center">
                    <strong>Bank BCA</strong><br>
                    Rekening: 1234567890<br>
                    Nama: RentalStyle Corp
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo h($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="proof" class="form-label">Unggah Bukti Pembayaran</label>
                        <input class="form-control" type="file" id="proof" name="proof" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Konfirmasi Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>