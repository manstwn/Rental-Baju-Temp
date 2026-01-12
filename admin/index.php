<?php
require_once __DIR__ . '/../inc/auth.php';
requireAdmin();
require_once __DIR__ . '/../inc/header.php';
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <h1>Admin Dashboard</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-collection"></i> Manage Clothes</h5>
                <p class="card-text">Add, edit, or delete items from the inventory.</p>
                <a href="clothes_list.php" class="btn btn-light">Go to Inventory</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cart-check"></i> Manage Rentals</h5>
                <p class="card-text">View active rentals and update their status.</p>
                <a href="rentals_list.php" class="btn btn-light">Go to Rentals</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning h-100">
            <div class="card-body text-dark">
                <h5 class="card-title"><i class="bi bi-cash-coin"></i> Verify Payments</h5>
                <p class="card-text">Check uploaded proofs and confirm payments.</p>
                <a href="payments_list.php" class="btn btn-dark">Go to Payments</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-secondary h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-tags"></i> Manage Categories</h5>
                <p class="card-text">Organize products into categories.</p>
                <a href="categories_list.php" class="btn btn-light">Go to Categories</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-info h-100">
            <div class="card-body text-dark">
                <h5 class="card-title"><i class="bi bi-gear"></i> Store Settings</h5>
                <p class="card-text">Manage store name, contact, and address.</p>
                <a href="settings.php" class="btn btn-light">Manage Settings</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>