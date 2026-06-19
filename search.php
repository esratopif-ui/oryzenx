<?php
require_once 'config.php';
if (!file_exists('config.php')) {
    header('Location: install.php');
    exit;
}

require_once 'includes/init.php';
require_once 'includes/functions.php';

$q = Security::sanitize($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'all';
$page = intval($_GET['page'] ?? 1);
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

$domains = [];
$posts = [];

if (!empty($q)) {
    if ($type === 'all' || $type === 'domains') {
        $domains = $db->table('domains')
            ->select('*')
            ->where('domain_name', 'LIKE', '%' . $q . '%')
            ->where('status', 'available')
            ->orderBy('featured', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get();
    }
    
    if ($type === 'all' || $type === 'blog') {
        $posts = $db->table('blog_posts')
            ->select('*')
            ->where('title', 'LIKE', '%' . $q . '%')
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit($limit, $offset)
            ->get();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Oryzenx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="search-section py-5">
        <div class="container">
            <h1 class="mb-4">Search Results</h1>
            
            <div class="search-bar mb-4">
                <form action="search.php" method="GET">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control form-control-lg" placeholder="Search domains or blog..." value="<?php echo htmlspecialchars($q); ?>" required>
                        <button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
            
            <?php if (!empty($q)): ?>
                <div class="row">
                    <?php if (!empty($domains)): ?>
                    <div class="col-lg-8">
                        <h3 class="mb-4">Domains</h3>
                        <div class="row g-4">
                            <?php foreach ($domains as $domain): ?>
                            <div class="col-md-6">
                                <div class="domain-card">
                                    <h5><?php echo sanitize($domain['domain_name']); ?></h5>
                                    <p class="text-muted"><?php echo truncate($domain['description'], 100); ?></p>
                                    <p class="price"><?php echo formatPrice($domain['price']); ?></p>
                                    <a href="#" class="btn btn-sm btn-primary">View Details</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($posts)): ?>
                    <div class="col-lg-4">
                        <h3 class="mb-4">Blog Posts</h3>
                        <?php foreach ($posts as $post): ?>
                        <div class="blog-search-item mb-3">
                            <h6><?php echo sanitize($post['title']); ?></h6>
                            <small class="text-muted">Posted <?php echo timeAgo($post['published_at']); ?></small>
                            <a href="#" class="btn btn-sm btn-outline-primary mt-2">Read</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Enter a search term to find domains or blog posts</div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>