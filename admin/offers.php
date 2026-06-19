<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
$db = Database::getInstance();
$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;
$offers = $db->table('domain_offers')
    ->select('o.*, d.domain_name, u.email as user_email')
    ->where('o.status', 'pending')
    ->orderBy('o.created_at', 'DESC')
    ->limit($limit, $offset)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Offers - Oryzenx Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container-fluid py-5">
        <h1 class="mb-4">Manage Offers</h1>
        <?php if (empty($offers)): ?>
        <div class="alert alert-info">No pending offers.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Domain</th>
                        <th>Offer Price</th>
                        <th>User Email</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($offers as $offer): ?>
                    <tr>
                        <td><?php echo sanitize($offer['domain_name']); ?></td>
                        <td><?php echo formatPrice($offer['offer_price']); ?></td>
                        <td><?php echo sanitize($offer['user_email']); ?></td>
                        <td><span class="badge bg-warning text-dark"><?php echo ucfirst($offer['status']); ?></span></td>
                        <td><?php echo formatDate($offer['created_at']); ?></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-success">Accept</a>
                            <a href="#" class="btn btn-sm btn-danger">Reject</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>