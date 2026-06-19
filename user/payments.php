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
$payments = $db->table('payments')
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
    <title>My Payments - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Payment History</h1>
        <?php if (empty($payments)): ?>
        <div class="alert alert-info">No payments yet.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?php echo sanitize($payment['order_id']); ?></td>
                        <td><?php echo formatPrice($payment['amount']); ?></td>
                        <td><span class="badge bg-info"><?php echo strtoupper(str_replace('_', ' ', $payment['payment_method'])); ?></span></td>
                        <td><span class="badge bg-<?php echo $payment['status'] === 'approved' ? 'success' : ($payment['status'] === 'rejected' ? 'danger' : 'warning'); ?>"><?php echo ucfirst($payment['status']); ?></span></td>
                        <td><?php echo formatDate($payment['created_at']); ?></td>
                        <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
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