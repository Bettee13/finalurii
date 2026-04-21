<?php

declare(strict_types=1);

require __DIR__ . '/includes/data.php';

$resumePath = __DIR__ . '/' . $site['resume']['path'];

if (!is_file($resumePath)) {
    http_response_code(404);
    echo 'Resume file not found.';
    exit;
}

header('Content-Description: File Transfer');
header('Content-Type: text/plain; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . basename($resumePath) . '"');
header('Content-Length: ' . (string) filesize($resumePath));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: public');

readfile($resumePath);
exit;