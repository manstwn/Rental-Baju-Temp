</main>

<?php
// Fetch Settings for Footer
$f_desc = "Menyediakan pakaian sewa berkualitas tinggi untuk semua acara spesial Anda. Terjangkau, bersih, dan bergaya.";
$f_email = "info@rentalstyle.com";
$f_wa = "+62 123 4567 890";
$f_address = "";

if (isset($pdo)) {
    $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
    $s = $stmt->fetch();
    if ($s) {
        if (!empty($s['description']))
            $f_desc = $s['description'];
        if (!empty($s['email']))
            $f_email = $s['email'];
        if (!empty($s['whatsapp']))
            $f_wa = $s['whatsapp'];
        if (!empty($s['address']))
            $f_address = $s['address'];
    }
}
?>
<footer class="footer mt-auto py-3 bg-dark text-white">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5>Kategori Tersedia</h5>
                <ul class="list-unstyled text-small">
                    <?php
                    if (isset($pdo)) {
                        $catStmt = $pdo->query("SELECT * FROM categories LIMIT 5");
                        while ($catRow = $catStmt->fetch()) {
                            echo '<li><a class="link-secondary text-decoration-none" href="' . BASE_URL . '/browse.php?category_id=' . $catRow['id'] . '">' . h($catRow['name']) . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Tentang Kami</h5>
                <p class="text-secondary small">
                    <?php echo nl2br(h($f_desc)); ?>
                </p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Kontak</h5>
                <ul class="list-unstyled text-small">
                    <li><span class="text-secondary"><?php echo h($f_email); ?></span></li>
                    <li><span class="text-secondary"><?php echo h($f_wa); ?> (Whatsapp)</span></li>
                    <?php if ($f_address): ?>
                        <li><span class="text-secondary"><?php echo h($f_address); ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-secondary mb-0">&copy;
            <?php echo date('Y'); ?> RentalStyle. Hak cipta dilindungi.
        </p>
    </div>
</footer>


<?php
// Fetch WhatsApp number for floating button
$whatsappNumber = '';
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT whatsapp FROM settings WHERE id = 1");
        $s = $stmt->fetch();
        if ($s && !empty($s['whatsapp'])) {
            $whatsappNumber = $s['whatsapp'];
        }
    } catch (Exception $e) {
        // Silent fail
    }
}
?>

<?php if ($whatsappNumber): ?>
    <a href="https://wa.me/<?php echo h($whatsappNumber); ?>" target="_blank" class="whatsapp-float"
        title="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <style>
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            background-color: #128c7e;
            color: #FFF;
            transform: scale(1.1);
        }

        @media print {
            .whatsapp-float {
                display: none;
            }
        }
    </style>
<?php endif; ?>

<!-- Bootstrap 5 Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>