<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
$db = Database::getInstance();
$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;
$domains = $db->table('domains')
    ->select('*')
    ->orderBy('created_at', 'DESC')
    ->limit($limit, $offset)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Domains - Oryzenx Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container-fluid py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manage Domains</h1>
            <a href="domains-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Domain</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Domain</th>
                        <th>Price</th>
                        <th>Quality</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($domains as $d): ?>
                    <tr>
                        <td><?php echo sanitize($d['domain_name']); ?></td>
                        <td><?php echo formatPrice($d['price']); ?></td>
                        <td><span class="badge bg-info"><?php echo ucfirst($d['quality']); ?></span></td>
                        <td><span class="badge bg-<?php echo $d['status'] === 'available' ? 'success' : 'warning'; ?>"><?php echo ucfirst($d['status']); ?></span></td>
                        <td><?php echo $d['featured'] ? '<i class="fas fa-star text-warning"></i>' : '-'; ?></td>
                        <td><?php echo formatDate($d['created_at']); ?></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>