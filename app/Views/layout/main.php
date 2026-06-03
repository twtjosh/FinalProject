<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Notices') ?> — Campus Board</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<?php
    $segments  = service('uri')->getSegments();
    $seg1      = $segments[0] ?? '';
    $seg2      = $segments[1] ?? '';
    $query     = service('uri')->getQuery();
    $isHome    = $seg1 === '';
    $isPosts   = $seg1 === 'posts' && $seg2 === '';
    $isMyPosts = str_contains($query, 'author=me');
    $isActivity = $seg1 === 'activity' || $seg1 === 'reports';
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= base_url('/') ?>">
            <span class="brand-mark" aria-hidden="true">CB</span>
            <span class="brand-text">
                <strong>Campus Board</strong>
                <span>Notices</span>
            </span>
        </a>
        <nav class="main-nav" aria-label="Main">
            <a href="<?= base_url('/') ?>" class="<?= $isHome ? 'active' : '' ?>">Home</a>
            <a href="<?= base_url('posts') ?>" class="<?= ($isPosts && ! $isMyPosts) || ($seg1 === 'posts' && is_numeric($seg2)) ? 'active' : '' ?>">All notices</a>
            <?php if (is_logged_in()) : ?>
                <a href="<?= base_url('posts?author=me') ?>" class="<?= $isMyPosts ? 'active' : '' ?>">My notices</a>
            <?php endif; ?>
            <a href="<?= base_url('activity') ?>" class="<?= $isActivity ? 'active' : '' ?>">Stats</a>
        </nav>
        <div class="user-menu">
            <?php if (is_logged_in()) : ?>
                <span class="user-pill"><?= esc(current_username() ?? '') ?></span>
                <a class="btn-nav" href="<?= base_url('posts/create') ?>">New notice</a>
                <a href="<?= base_url('profile') ?>">Account</a>
                <a href="<?= base_url('logout') ?>">Sign out</a>
            <?php else : ?>
                <a href="<?= base_url('login') ?>">Sign in</a>
                <a class="btn-nav" href="<?= base_url('register') ?>">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="site-main" id="main-content">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="flash flash-success" role="alert"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="flash flash-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="site-footer">
    <div class="footer-inner">
        <div><strong>Campus Board</strong> · Campus notices &amp; replies</div>
        <div><a href="<?= base_url('posts') ?>">All notices</a></div>
    </div>
</footer>
</body>
</html>
