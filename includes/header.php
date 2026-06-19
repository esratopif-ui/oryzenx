<?php
// Simple header file
require_once ROOT_PATH . 'config.php';
require_once ROOT_PATH . 'includes/init.php';
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-globe" style="color: #667eea;"></i> <strong><?php echo SITE_NAME; ?></strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('search'); ?>">Domains</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('blog'); ?>">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('contact'); ?>">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('user/dashboard.php'); ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="logout()">Logout</a></li>
                    <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('login'); ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo route('register'); ?>">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<script>
function logout() {
    if (confirm('Are you sure?')) {
        window.location.href = '<?php echo route('logout.php'); ?>';
    }
}
</script>