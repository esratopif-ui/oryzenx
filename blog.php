<?php
require_once '../config.php';
if (!file_exists('../config.php')) {
    header('Location: install.php');
    exit;
}
require_once '../includes/init.php';
require_once '../includes/functions.php';

$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

$posts = $db->table('blog_posts')
    ->select('*')
    ->where('status', 'published')
    ->orderBy('published_at', 'DESC')
    ->limit($limit, $offset)
    ->get();

$total = $db->table('blog_posts')
    ->select('COUNT(*) as count')
    ->where('status', 'published')
    ->first()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="blog-section py-5">
        <div class="container">
            <h1 class="mb-5">Blog</h1>
            <div class="row g-4">
                <?php if (empty($posts)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No blog posts yet.</div>
                </div>
                <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="blog-card">
                        <?php if ($post['featured_image']): ?>
                        <img src="<?php echo upload_url($post['featured_image']); ?>" alt="<?php echo sanitize($post['title']); ?>" class="blog-image">
                        <?php endif; ?>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> <?php echo formatDate($post['published_at']); ?>
                                </small>
                            </div>
                            <h5><?php echo sanitize($post['title']); ?></h5>
                            <p class="text-muted"><?php echo truncate($post['excerpt'], 100); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-heart text-danger"></i> <?php echo $post['likes'] + $post['loves']; ?>
                                </small>
                                <a href="blog/<?php echo sanitize($post['slug']); ?>" class="btn btn-sm btn-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>