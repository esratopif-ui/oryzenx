<?php
require_once 'config.php';
require_once 'includes/init.php';
require_once 'includes/functions.php';
requireLogin();
$user = user();
$db = Database::getInstance();
$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;
$total = $db->table('domain_offers')
    ->select('COUNT(*) as count')
    ->where('user_id', $user['id'])
    ->first()['count'];
$offers = $db->table('domain_offers')
    ->select('o.*, d.domain_name, d.price')
    ->where('o.user_id', $user['id'])
    ->orderBy('o.created_at', 'DESC')
    ->limit($limit, $offset)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Offers - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">My Offers</h1>
        <?php if (empty($offers)): ?>
        <div class="alert alert-info">You haven't made any offers yet.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Domain</th>
                        <th>Offer Price</th>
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
                        <td><span class="badge bg-<?php echo $offer['status'] === 'accepted' ? 'success' : ($offer['status'] === 'rejected' ? 'danger' : 'warning'); ?> text-dark"><?php echo ucfirst($offer['status']); ?></span></td>
                        <td><?php echo formatDate($offer['created_at']); ?></td>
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