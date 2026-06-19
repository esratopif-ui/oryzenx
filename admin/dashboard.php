<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
$db = Database::getInstance();
$stats = [
    'users' => $db->table('users')->select('COUNT(*) as count')->first()['count'],
    'domains' => $db->table('domains')->select('COUNT(*) as count')->first()['count'],
    'offers' => $db->table('domain_offers')->select('COUNT(*) as count')->first()['count'],
    'payments' => $db->table('payments')->select('COUNT(*) as count')->first()['count']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container-fluid py-5">
        <h1 class="mb-5">Dashboard</h1>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Total Users</p>
                                <h3 class="mb-0"><?php echo $stats['users']; ?></h3>
                            </div>
                            <div style="font-size: 40px; color: #667eea; opacity: 0.2;"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Total Domains</p>
                                <h3 class="mb-0"><?php echo $stats['domains']; ?></h3>
                            </div>
                            <div style="font-size: 40px; color: #764ba2; opacity: 0.2;"><i class="fas fa-globe"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Pending Offers</p>
                                <h3 class="mb-0"><?php echo $stats['offers']; ?></h3>
                            </div>
                            <div style="font-size: 40px; color: #f093fb; opacity: 0.2;"><i class="fas fa-handshake"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Payments</p>
                                <h3 class="mb-0"><?php echo $stats['payments']; ?></h3>
                            </div>
                            <div style="font-size: 40px; color: #4facfe; opacity: 0.2;"><i class="fas fa-credit-card"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../includes/admin-footer.php'; ?>
</body>
</html>