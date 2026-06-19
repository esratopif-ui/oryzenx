<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
$db = Database::getInstance();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $domain_name = Security::sanitize($_POST['domain_name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $quality = $_POST['quality'] ?? 'fair';
    $description = Security::sanitize($_POST['description'] ?? '');
    
    if (empty($domain_name) || $price <= 0) {
        $errors[] = 'Domain name and price are required';
    } else {
        $db->table('domains')
            ->insert([
                'domain_name' => $domain_name,
                'extension' => Helper::getDomainExtension($domain_name),
                'price' => $price,
                'quality' => $quality,
                'description' => $description,
                'status' => 'available'
            ])
            ->execute();
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Domain - Oryzenx Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Add New Domain</h1>
        <?php if ($success): ?>
        <div class="alert alert-success">Domain added successfully!</div>
        <?php endif; ?>
        <?php if ($errors): ?>
        <div class="alert alert-danger"><?php echo implode('<br/>', $errors); ?></div>
        <?php endif; ?>
        <form method="POST" class="needs-validation">
            <div class="mb-3">
                <label class="form-label">Domain Name</label>
                <input type="text" name="domain_name" class="form-control" placeholder="example.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Quality</label>
                <select name="quality" class="form-control">
                    <option value="fair">Fair</option>
                    <option value="good">Good</option>
                    <option value="excellent">Excellent</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Domain</button>
        </form>
    </div>
</body>
</html>