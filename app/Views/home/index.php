<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="home-intro">
    <div class="hero">
        <h1>Campus notices</h1>
        <p>Announcements, events, lost &amp; found, and academic updates. Reading is open to everyone; posting requires a free account.</p>
        <div class="btn-row">
            <a class="btn" href="<?= base_url('posts') ?>">View all notices</a>
            <?php if (! is_logged_in()) : ?>
                <a class="btn btn-secondary" href="<?= base_url('register') ?>">Register</a>
            <?php else : ?>
                <a class="btn btn-secondary" href="<?= base_url('posts/create') ?>">Post a notice</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (! is_logged_in()) : ?>
    <div class="guest-hint card">
        <p><strong>New here?</strong> Register once, then you can publish notices, reply to others, and upload a profile photo.</p>
        <a href="<?= base_url('login') ?>">Sign in</a> if you already have an account.
    </div>
    <?php endif; ?>
</div>

<div class="home-columns">
    <div class="card">
        <h2>Quick links</h2>
        <ul class="link-list">
            <?php foreach (post_categories() as $slug => $label) : ?>
                <li><a href="<?= base_url('posts?category=' . $slug) ?>"><?= esc($label) ?></a></li>
            <?php endforeach; ?>
            <li><a href="<?= base_url('activity') ?>">Board statistics</a></li>
        </ul>
    </div>

    <div class="card card-muted">
        <h2>How to use this site</h2>
        <ol class="plain-list">
            <li>Open <a href="<?= base_url('posts') ?>">All notices</a> and filter or search.</li>
            <li>Click a title to read the full post and replies.</li>
            <li>Sign in to post or reply — authors get email when someone responds.</li>
        </ol>
    </div>
</div>

<?php if (! empty($recentPosts)) : ?>
<section class="card card-flat">
    <div class="section-title">
        <h2>Recent posts</h2>
        <a href="<?= base_url('posts') ?>">See all</a>
    </div>
    <div class="notice-grid">
        <?php foreach ($recentPosts as $post) : ?>
            <?= view('partials/notice_card', ['post' => $post]) ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>
