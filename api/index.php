<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../includes/init.php';
require_once '../includes/functions.php';

$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$parts = explode('/', trim($endpoint, '/'));
$resource = $parts[0] ?? '';
$action = $parts[1] ?? '';

if ($resource === 'domain' && $action === 'make-offer') {
    if ($method !== 'POST') {
        response(false, 'Method not allowed');
    }
    
    if (!isLoggedIn()) {
        response(false, 'Please login first');
    }
    
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        response(false, 'Security token invalid');
    }
    
    $domain_id = intval($_POST['domain_id'] ?? 0);
    $email = Security::sanitizeEmail($_POST['email'] ?? '');
    $offer_price = floatval($_POST['offer_price'] ?? 0);
    $message = Security::sanitize($_POST['message'] ?? '');
    
    if ($domain_id <= 0 || $offer_price < MIN_OFFER_PRICE) {
        response(false, 'Invalid offer details');
    }
    
    $domain = $db->table('domains')
        ->select('*')
        ->where('id', $domain_id)
        ->first();
    
    if (!$domain) {
        response(false, 'Domain not found');
    }
    
    $db->table('domain_offers')
        ->insert([
            'domain_id' => $domain_id,
            'user_id' => userId(),
            'user_email' => $email,
            'offer_price' => $offer_price,
            'message' => $message
        ])
        ->execute();
    
    response(true, 'Offer submitted successfully');
}

if ($resource === 'search') {
    $q = Security::sanitize($_GET['q'] ?? '');
    $type = $_GET['type'] ?? 'all';
    
    $results = [];
    
    if ($type === 'all' || $type === 'domains') {
        $domains = $db->table('domains')
            ->select('*')
            ->where('domain_name', 'LIKE', '%' . $q . '%')
            ->limit(5)
            ->get();
        $results['domains'] = $domains;
    }
    
    if ($type === 'all' || $type === 'blog') {
        $posts = $db->table('blog_posts')
            ->select('*')
            ->where('title', 'LIKE', '%' . $q . '%')
            ->where('status', 'published')
            ->limit(5)
            ->get();
        $results['posts'] = $posts;
    }
    
    response(true, 'Search results', $results);
}

response(false, 'Endpoint not found');
?>