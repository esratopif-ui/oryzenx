<?php
require_once 'config.php';
if (!file_exists('config.php')) {
    header('Location: install.php');
    exit;
}
require_once 'includes/init.php';
require_once 'includes/functions.php';

$slug = Security::sanitize($_GET['slug'] ?? '');
if (empty($slug)) {
    header('Location: blog.php');
    exit;
}

$post = $db->table('blog_posts')
    ->select('*')
    ->where('slug', $slug)
    ->where('status', 'published')
    ->first();

if (!$post) {
    header('Location: blog.php');
    exit;
}

// Update view count
$db->table('blog_posts')
    ->update(['views' => $post['views'] + 1])
    ->where('id', $post['id'])
    ->execute();

$author = $db->table('users')
    ->select('*')
    ->where('id', $post['author_id'])
    ->first();

$total_reactions = ($post['likes'] ?? 0) + ($post['loves'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($post['title']); ?> - Oryzenx Blog</title>
    <meta name="description" content="<?php echo sanitize($post['meta_description']); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <article class="blog-post py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <?php if ($post['featured_image']): ?>
                    <img src="<?php echo upload_url($post['featured_image']); ?>" alt="<?php echo sanitize($post['title']); ?>" class="img-fluid rounded mb-4" style="max-height: 400px; object-fit: cover; width: 100%;">
                    <?php endif; ?>
                    
                    <h1 class="mb-3"><?php echo sanitize($post['title']); ?></h1>
                    
                    <div class="post-meta mb-4">
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i> <?php echo formatDate($post['published_at']); ?>
                            <span class="ms-3">
                                <i class="fas fa-user"></i> By <?php echo sanitize($author['name'] ?? 'Unknown'); ?>
                            </span>
                            <span class="ms-3">
                                <i class="fas fa-eye"></i> <?php echo $post['views']; ?> views
                            </span>
                        </small>
                    </div>
                    
                    <div class="post-content mb-4">
                        <?php echo $post['content']; ?>
                    </div>
                    
                    <div class="post-reactions mb-4">
                        <h6>Reactions</h6>
                        <button class="btn btn-sm btn-outline-danger" onclick="reactToPost(<?php echo $post['id']; ?>, 'like')">
                            <i class="fas fa-heart"></i> Like (<?php echo $post['likes']; ?>)
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="reactToPost(<?php echo $post['id']; ?>, 'love')">
                            <i class="fas fa-star"></i> Love (<?php echo $post['loves']; ?>)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </article>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function reactToPost(postId, reactionType) {
        fetch('<?php echo SITE_URL; ?>/api/index.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'endpoint=blog/post/' + postId + '/reaction&reaction_type=' + reactionType
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
    </script>
</body>
</html>