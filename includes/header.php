<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle) ?></title>
    <meta name="description" content="<?= escape($site['hero']['description']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="container header-inner">
                <a class="brand" href="?page=home">
                    <span class="brand-mark">DZH</span>
                    <span>
                        <strong><?= escape($site['brand']) ?></strong>
                        <small><?= escape($site['tagline']) ?></small>
                    </span>
                </a>
                <nav class="site-nav" aria-label="Main navigation">
                    <?php foreach ($site['pages'] as $key => $navItem): ?>
                        <a class="<?= escape(isActivePage($page, $key)) ?>" href="?page=<?= escape($key) ?>">
                            <?= escape($navItem['nav']) ?>
                        </a>
                    <?php endforeach; ?>
                    <a class="resume-link" href="download-resume.php"><?= escape($site['resume']['label']) ?></a>
                </nav>
            </div>
        </header>
        <main>