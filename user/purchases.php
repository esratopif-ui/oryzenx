<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireLogin();
$user = user();
$db = Database::getInstance();
$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;
$purchases = $db->table('purchases')
    ->select('*')
    ->where('user_id', $user['id'])
    ->orderBy('created_at', 'DESC')
    ->limit($limit, $offset)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Purchases - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Purchase History</h1>
        <?php if (empty($purchases)): ?>
        <div class="alert alert-info">No purchases yet.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Domain</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($purchases as $purchase): ?>
                    <tr>
                        <td><?php echo $purchase['domain_id']; ?></td>
                        <td><?php echo formatPrice($purchase['purchase_price']); ?></td>
                        <td><span class="badge bg-<?php echo $purchase['status'] === 'completed' ? 'success' : 'warning'; ?>"><?php echo ucfirst($purchase['status']); ?></span></td>
                        <td><?php echo formatDate($purchase['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>