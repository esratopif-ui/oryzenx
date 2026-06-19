<?php
require_once 'config.php';
require_once 'includes/init.php';
require_once 'includes/functions.php';
$auth = new Auth();
$db = Database::getInstance();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid';
    }
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (empty($token)) {
        $errors[] = 'Reset token is missing';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }
    if (empty($errors)) {
        $result = $auth->resetPassword($token, $password);
        if ($result['status']) {
            echo '<div class="alert alert-success">Password reset successful. <a href="login.php">Login here</a></div>';
            exit;
        } else {
            $errors[] = $result['message'];
        }
    }
}
$token = $_GET['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 50px; max-width: 500px; width: 100%; }
        .auth-header { text-align: center; margin-bottom: 40px; }
        .auth-header h1 { font-size: 32px; font-weight: 700; color: #333; }
        .auth-header p { color: #666; font-size: 16px; }
        .form-control { border: 2px solid #e9ecef; border-radius: 10px; padding: 12px 15px; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h1>Reset Password</h1>
            <p>Create a new password for your account</p>
        </div>
        <?php if ($errors): ?>
        <div class="alert alert-danger"><?php echo implode('<br/>', $errors); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" minlength="8" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Reset Password</button>
        </form>
    </div>
</body>
</html>