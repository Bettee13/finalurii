<?php

declare(strict_types=1);

require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/helpers.php';

$allowedPages = ['home', 'about', 'projects', 'contact'];
$page = $_GET['page'] ?? 'home';
$page = in_array($page, $allowedPages, true) ? $page : 'home';

$contactErrors = [];
$contactSuccess = null;
$oldInput = [
    'name' => '',
    'email' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'contact') {
    $result = handleContactForm($_POST, __DIR__ . '/storage/messages.json');
    $contactErrors = $result['errors'];
    $contactSuccess = $result['success'];
    $oldInput = $result['old'];
    $page = 'contact';
}

$pageTitle = $site['pages'][$page]['title'] . ' | ' . $site['brand'];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/pages/' . $page . '.php';
require __DIR__ . '/includes/footer.php';