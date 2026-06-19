<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
$db = Database::getInstance();
$logs = $db->table('activity_logs')
    ->select('*')
    ->orderBy('created_at', 'DESC')
    ->limit(100)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Oryzenx Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container-fluid py-5">
        <h1 class="mb-4">Activity Logs</h1>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Status</th>
                        <th>IP Address</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?php echo $log['user_id'] ? 'User #' . $log['user_id'] : 'Guest'; ?></td>
                        <td><span class="badge bg-info"><?php echo ucfirst($log['action']); ?></span></td>
                        <td><?php echo sanitize($log['module']); ?></td>
                        <td><span class="badge bg-<?php echo $log['status'] === 'success' ? 'success' : 'danger'; ?>"><?php echo ucfirst($log['status']); ?></span></td>
                        <td><code><?php echo sanitize($log['ip_address']); ?></code></td>
                        <td><?php echo formatDate($log['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>