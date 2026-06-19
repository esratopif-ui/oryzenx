<?php
require_once 'config.php';
require_once 'includes/init.php';
require_once 'includes/functions.php';

$auth = new Auth();
$auth->logout();
header('Location: ' . SITE_URL . '/login.php');
exit;