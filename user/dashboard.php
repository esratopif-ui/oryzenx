<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireLogin();
$user = user();
$db = Database::getInstance();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Welcome, <?php echo sanitize($user['name']); ?>!</h1>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h3>My Offers</h3>
                        <p class="text-muted">0</p>
                        <a href="offers.php" class="btn btn-sm btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-credit-card fa-3x text-success mb-3"></i>
                        <h3>Payments</h3>
                        <p class="text-muted">0</p>
                        <a href="payments.php" class="btn btn-sm btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-shopping-bag fa-3x text-primary mb-3"></i>
                        <h3>Purchases</h3>
                        <p class="text-muted">0</p>
                        <a href="purchases.php" class="btn btn-sm btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-bell fa-3x text-warning mb-3"></i>
                        <h3>Notifications</h3>
                        <p class="text-muted">0</p>
                        <a href="notifications.php" class="btn btn-sm btn-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>