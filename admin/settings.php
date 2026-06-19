<?php
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Oryzenx Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/admin-header.php'; ?>
    <div class="container py-5">
        <h1 class="mb-4">Site Settings</h1>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="list-group">
                    <a href="#general" class="list-group-item list-group-item-action active" data-bs-toggle="list">General</a>
                    <a href="#payment" class="list-group-item list-group-item-action" data-bs-toggle="list">Payment</a>
                    <a href="#email" class="list-group-item list-group-item-action" data-bs-toggle="list">Email</a>
                </div>
            </div>
            <div class="col-md-9">
                <div id="general" class="content">
                    <h3>General Settings</h3>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" class="form-control" value="Oryzenx">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
                <div id="payment" class="content" style="display:none;">
                    <h3>Payment Settings</h3>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">USDT BEP20 Address</label>
                            <input type="text" class="form-control" value="0x79395cbf73a98c48bfa53480d16cd5b428b5aff9">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">TRX Address</label>
                            <input type="text" class="form-control" value="TLKZgeHU45vMuZcHeEHQ95GZQ2UhB3cfxV">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
                <div id="email" class="content" style="display:none;">
                    <h3>Email Settings</h3>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" value="smtp.gmail.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Port</label>
                            <input type="number" class="form-control" value="587">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>