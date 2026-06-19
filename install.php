<?php
/**
 * Oryzenx Installation Wizard
 * Version: 1.0.0
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Step 1: Check PHP Version
$php_version = phpversion();
$required_php = '8.0.0';
$php_check = version_compare($php_version, $required_php, '>=');

// Step 2: Check Required Extensions
$required_extensions = [
    'pdo',
    'pdo_mysql',
    'json',
    'curl',
    'gd',
    'mbstring',
    'openssl'
];

$extensions_status = [];
foreach ($required_extensions as $ext) {
    $extensions_status[$ext] = extension_loaded($ext);
}

// Step 3: Check File Permissions
$writable_dirs = [
    'config',
    'uploads',
    'uploads/blog',
    'uploads/domains',
    'uploads/payments',
    'logs'
];

$permissions_status = [];
foreach ($writable_dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $permissions_status[$dir] = is_writable($dir);
}

// Handle Form Submission
$step = $_GET['step'] ?? 1;
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($step) {
        case 1:
            if (!$php_check || in_array(false, $extensions_status) || in_array(false, $permissions_status)) {
                $errors[] = "System requirements not met";
            }
            break;

        case 2:
            $db_host = htmlspecialchars($_POST['db_host'] ?? 'localhost');
            $db_name = htmlspecialchars($_POST['db_name'] ?? 'oryzenx_db');
            $db_user = htmlspecialchars($_POST['db_user'] ?? 'root');
            $db_pass = $_POST['db_pass'] ?? '';

            if (empty($db_host) || empty($db_name) || empty($db_user)) {
                $errors[] = "Database credentials are required";
            } else {
                try {
                    $dsn = "mysql:host=$db_host;charset=utf8mb4";
                    $pdo = new PDO($dsn, $db_user, $db_pass);
                    
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $pdo->exec("USE `$db_name`");
                    
                    $_SESSION['db_config'] = [
                        'host' => $db_host,
                        'name' => $db_name,
                        'user' => $db_user,
                        'pass' => $db_pass
                    ];
                    
                    $success = true;
                } catch (PDOException $e) {
                    $errors[] = "Database connection failed: " . $e->getMessage();
                }
            }
            break;

        case 3:
            if (isset($_SESSION['db_config'])) {
                $site_name = htmlspecialchars($_POST['site_name'] ?? 'Oryzenx');
                $site_email = htmlspecialchars($_POST['site_email'] ?? 'contact@oryzenx.com');
                $site_url = htmlspecialchars($_POST['site_url'] ?? 'https://oryzenx.com');
                
                if (empty($site_name) || empty($site_email) || empty($site_url)) {
                    $errors[] = "All settings are required";
                } else {
                    $_SESSION['site_settings'] = [
                        'name' => $site_name,
                        'email' => $site_email,
                        'url' => $site_url
                    ];
                    $success = true;
                }
            }
            break;

        case 4:
            if (isset($_SESSION['db_config'])) {
                $admin_name = htmlspecialchars($_POST['admin_name'] ?? '');
                $admin_email = htmlspecialchars($_POST['admin_email'] ?? '');
                $admin_password = $_POST['admin_password'] ?? '';
                $admin_confirm = $_POST['admin_confirm'] ?? '';

                if (empty($admin_name) || empty($admin_email) || empty($admin_password)) {
                    $errors[] = "All admin fields are required";
                } elseif ($admin_password !== $admin_confirm) {
                    $errors[] = "Passwords do not match";
                } elseif (strlen($admin_password) < 8) {
                    $errors[] = "Password must be at least 8 characters";
                } else {
                    try {
                        $dsn = "mysql:host={$_SESSION['db_config']['host']};dbname={$_SESSION['db_config']['name']};charset=utf8mb4";
                        $pdo = new PDO($dsn, $_SESSION['db_config']['user'], $_SESSION['db_config']['pass']);
                        
                        $admin_hash = password_hash($admin_password, PASSWORD_BCRYPT);
                        $stmt = $pdo->prepare("INSERT INTO ory_users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
                        $stmt->execute([$admin_name, $admin_email, $admin_hash, 'admin']);
                        
                        $_SESSION['admin_created'] = true;
                        $success = true;
                    } catch (Exception $e) {
                        if (strpos($e->getMessage(), 'Duplicate') !== false) {
                            $errors[] = "Email already exists";
                        } else {
                            $errors[] = $e->getMessage();
                        }
                    }
                }
            }
            break;

        case 5:
            if (isset($_SESSION['db_config']) && isset($_SESSION['site_settings'])) {
                try {
                    $config_content = "<?php\ndefine(\"DB_HOST\", \"" . $_SESSION['db_config']['host'] . "\");\ndefine(\"DB_NAME\", \"" . $_SESSION['db_config']['name'] . "\");\ndefine(\"DB_USER\", \"" . $_SESSION['db_config']['user'] . "\");\ndefine(\"DB_PASS\", \"" . $_SESSION['db_config']['pass'] . "\");\ndefine(\"DB_PREFIX\", \"ory_\");\ndefine(\"SITE_NAME\", \"" . $_SESSION['site_settings']['name'] . "\");\ndefine(\"SITE_EMAIL\", \"" . $_SESSION['site_settings']['email'] . "\");\ndefine(\"SITE_URL\", \"" . $_SESSION['site_settings']['url'] . "\");\ndefine(\"SITE_VERSION\", \"1.0.0\");\ndefine(\"ENVIRONMENT\", \"production\");\ndefine(\"DEBUG_MODE\", false);\ndefine(\"ROOT_PATH\", dirname(__FILE__) . \"/\");\ndefine(\"UPLOAD_PATH\", ROOT_PATH . \"uploads/\");\ndefine(\"LOG_PATH\", ROOT_PATH . \"logs/\");\ndefine(\"ASSETS_PATH\", ROOT_PATH . \"assets/\");\ndefine(\"SITE_ROOT\", SITE_URL . \"/\");\ndefine(\"ASSETS_URL\", SITE_URL . \"/assets/\");\ndefine(\"UPLOAD_URL\", SITE_URL . \"/uploads/\");\ndefine(\"SESSION_TIMEOUT\", 3600);\ndefine(\"REMEMBER_ME_DAYS\", 30);\ndefine(\"SESSION_NAME\", \"oryzenx_session\");\ndefine(\"JWT_SECRET\", \"" . bin2hex(random_bytes(32)) . "\");\ndefine(\"ENCRYPTION_KEY\", \"" . bin2hex(random_bytes(32)) . "\");\ndefine(\"WALLET_USDT_BEP20\", \"0x79395cbf73a98c48bfa53480d16cd5b428b5aff9\");\ndefine(\"WALLET_TRX\", \"TLKZgeHU45vMuZcHeEHQ95GZQ2UhB3cfxV\");\ndefine(\"WALLET_TRC20\", \"TLKZgeHU45vMuZcHeEHQ95GZQ2UhB3cfxV\");\ndefine(\"ITEMS_PER_PAGE\", 15);\ndefine(\"MAX_UPLOAD_SIZE\", 10 * 1024 * 1024);\ndefine(\"ALLOWED_EXTENSIONS\", [\"jpg\", \"jpeg\", \"png\", \"gif\", \"pdf\"]);\ndefine(\"IMAGE_QUALITY\", 80);\ndefine(\"IMAGE_MAX_WIDTH\", 1920);\ndefine(\"IMAGE_MAX_HEIGHT\", 1080);\ndefine(\"SMTP_HOST\", \"smtp.gmail.com\");\ndefine(\"SMTP_PORT\", 587);\ndefine(\"SMTP_USER\", \"your-email@gmail.com\");\ndefine(\"SMTP_PASS\", \"your-app-password\");\ndefine(\"MIN_OFFER_PRICE\", 150);\ndefine(\"TIMEZONE\", \"UTC\");\ndefine(\"CACHE_ENABLED\", true);\ndefine(\"CACHE_DURATION\", 3600);\n?> ";
                    
                    if (!file_put_contents('config.php', $config_content)) {
                        throw new Exception("Cannot write config.php file");
                    }
                    
                    $_SESSION['installation_complete'] = true;
                    $success = true;
                } catch (Exception $e) {
                    $errors[] = "Failed to create config: " . $e->getMessage();
                }
            }
            break;
    }

    if ($success && $step < 5) {
        header("Location: install.php?step=" . ($step + 1));
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oryzenx Installation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .install-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 50px;
            max-width: 600px;
            width: 100%;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 48px; color: #667eea; margin-bottom: 20px; }
        .header h1 { font-size: 32px; font-weight: 700; color: #333; margin-bottom: 10px; }
        .header p { color: #666; font-size: 16px; }
        .step-indicator { display: flex; justify-content: space-between; margin-bottom: 40px; position: relative; }
        .step-dot { width: 50px; height: 50px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #666; position: relative; z-index: 1; transition: all 0.3s ease; }
        .step-dot.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4); }
        .step-dot.completed { background: #28a745; color: white; }
        .step-line { position: absolute; top: 25px; left: 0; right: 0; height: 2px; background: #e9ecef; z-index: 0; }
        .error-alert { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .success-alert { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .form-control { border: 2px solid #e9ecef; border-radius: 10px; padding: 12px 15px; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .status-item { display: flex; align-items: center; padding: 12px; margin-bottom: 10px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #e9ecef; }
        .status-item.ok { background: #f0f9ff; border-left-color: #28a745; }
        .status-item.error { background: #fff5f5; border-left-color: #dc3545; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="header">
            <div class="logo"><i class="fas fa-globe"></i></div>
            <h1>Oryzenx Setup</h1>
            <p>Installation Wizard</p>
        </div>

        <?php if (isset($_SESSION['installation_complete'])): ?>
            <div class="text-center">
                <div style="font-size: 60px; color: #28a745; margin-bottom: 20px;"><i class="fas fa-check-circle"></i></div>
                <h3>Installation Complete!</h3>
                <p class="text-muted">Your Oryzenx website is ready to use.</p>
                <div style="background: #f0f9ff; border-left: 4px solid #0066cc; padding: 15px; border-radius: 10px; margin: 20px 0;">
                    <p style="margin: 0; color: #0066cc;"><strong>Important:</strong> Delete install.php for security</p>
                </div>
                <a href="login.php" class="btn btn-primary btn-lg mt-4">Go to Login</a>
            </div>
        <?php else: ?>
            <?php if ($step == 1): ?>
                <div class="step-indicator"><div class="step-line"></div>
                    <div class="step-dot active">1</div>
                    <div class="step-dot">2</div><div class="step-dot">3</div><div class="step-dot">4</div><div class="step-dot">5</div>
                </div>
                <h3 class="mb-4">System Requirements Check</h3>
                <div class="mb-4">
                    <h6 class="mb-3">PHP Version</h6>
                    <div class="status-item <?php echo $php_check ? 'ok' : 'error'; ?>">
                        <div style="font-size: 20px; margin-right: 15px; width: 30px; text-align: center; color: <?php echo $php_check ? '#28a745' : '#dc3545'; ?>"><i class="fas fa-<?php echo $php_check ? 'check' : 'times'; ?>"></i></div>
                        <div><strong>PHP <?php echo $php_version; ?></strong><br/><small class="text-muted">Required: PHP <?php echo $required_php; ?> or higher</small></div>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="mb-3">Required Extensions</h6>
                    <?php foreach ($extensions_status as $ext => $ok): ?>
                    <div class="status-item <?php echo $ok ? 'ok' : 'error'; ?>">
                        <div style="font-size: 20px; margin-right: 15px; width: 30px; text-align: center; color: <?php echo $ok ? '#28a745' : '#dc3545'; ?>"><i class="fas fa-<?php echo $ok ? 'check' : 'times'; ?>"></i></div>
                        <strong><?php echo strtoupper($ext); ?></strong>
                    </div>
                    <?php endforeach; ?>
                </div>
                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100" <?php echo ($php_check && !in_array(false, $extensions_status)) ? '' : 'disabled'; ?>>
                        Continue to Database Setup
                    </button>
                </form>
            <?php elseif ($step == 2): ?>
                <div class="step-indicator"><div class="step-line"></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot active">2</div><div class="step-dot">3</div><div class="step-dot">4</div><div class="step-dot">5</div>
                </div>
                <h3 class="mb-4">Database Configuration</h3>
                <?php if ($errors): foreach ($errors as $error): ?>
                <div class="error-alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                <?php endforeach; endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Database Host</label>
                    <input type="text" name="db_host" class="form-control" value="localhost" required></div>
                    <div class="mb-3"><label class="form-label">Database Name</label>
                    <input type="text" name="db_name" class="form-control" value="oryzenx_db" required></div>
                    <div class="mb-3"><label class="form-label">Database User</label>
                    <input type="text" name="db_user" class="form-control" value="root" required></div>
                    <div class="mb-3"><label class="form-label">Database Password</label>
                    <input type="password" name="db_pass" class="form-control"></div>
                    <div style="display: flex; gap: 10px;">
                        <a href="install.php?step=1" class="btn btn-secondary flex-grow-1">Back</a>
                        <button type="submit" class="btn btn-primary flex-grow-1">Continue</button>
                    </div>
                </form>
            <?php elseif ($step == 3): ?>
                <div class="step-indicator"><div class="step-line"></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot active">3</div><div class="step-dot">4</div><div class="step-dot">5</div>
                </div>
                <h3 class="mb-4">Website Settings</h3>
                <?php if ($errors): foreach ($errors as $error): ?>
                <div class="error-alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                <?php endforeach; endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="Oryzenx" required></div>
                    <div class="mb-3"><label class="form-label">Site Email</label>
                    <input type="email" name="site_email" class="form-control" value="contact@oryzenx.com" required></div>
                    <div class="mb-3"><label class="form-label">Site URL</label>
                    <input type="url" name="site_url" class="form-control" value="https://oryzenx.com" required></div>
                    <div style="display: flex; gap: 10px;">
                        <a href="install.php?step=2" class="btn btn-secondary flex-grow-1">Back</a>
                        <button type="submit" class="btn btn-primary flex-grow-1">Continue</button>
                    </div>
                </form>
            <?php elseif ($step == 4): ?>
                <div class="step-indicator"><div class="step-line"></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot active">4</div><div class="step-dot">5</div>
                </div>
                <h3 class="mb-4">Create Admin Account</h3>
                <?php if ($errors): foreach ($errors as $error): ?>
                <div class="error-alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                <?php endforeach; endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Admin Name</label>
                    <input type="text" name="admin_name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Admin Email</label>
                    <input type="email" name="admin_email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password</label>
                    <input type="password" name="admin_password" class="form-control" minlength="8" required></div>
                    <div class="mb-3"><label class="form-label">Confirm Password</label>
                    <input type="password" name="admin_confirm" class="form-control" minlength="8" required></div>
                    <div style="display: flex; gap: 10px;">
                        <a href="install.php?step=3" class="btn btn-secondary flex-grow-1">Back</a>
                        <button type="submit" class="btn btn-primary flex-grow-1">Continue</button>
                    </div>
                </form>
            <?php elseif ($step == 5): ?>
                <div class="step-indicator"><div class="step-line"></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot completed"><i class="fas fa-check"></i></div>
                    <div class="step-dot active">5</div>
                </div>
                <h3 class="mb-4">Finalizing Setup</h3>
                <?php if ($errors): foreach ($errors as $error): ?>
                <div class="error-alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                <?php endforeach; endif; ?>
                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-check"></i> Complete Installation
                    </button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>