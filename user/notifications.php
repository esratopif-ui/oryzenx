<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireLogin();
$user = user();
$db = Database::getInstance();
$notifications = $db->table('notifications')
    ->select('*')
    ->where('user_id', $user['id'])
    ->orderBy('created_at', 'DESC')
    ->limit(50)
    ->get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Notifications</h1>
        <?php if (empty($notifications)): ?>
        <div class="alert alert-info">No notifications yet.</div>
        <?php else: ?>
        <div class="list-group">
            <?php foreach ($notifications as $notif): ?>
            <a href="<?php echo htmlspecialchars($notif['action_url'] ?? '#'); ?>" class="list-group-item list-group-item-action <?php echo !$notif['is_read'] ? 'active' : ''; ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1"><?php echo sanitize($notif['title']); ?></h6>
                        <p class="mb-0 text-muted"><?php echo sanitize($notif['message']); ?></p>
                    </div>
                    <small class="text-muted"><?php echo timeAgo($notif['created_at']); ?></small>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>