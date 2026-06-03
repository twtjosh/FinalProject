<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= view('partials/breadcrumb', ['breadcrumbs' => [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => $myPosts ? 'My notices' : 'All notices'],
]]) ?>

<div class="page-header page-header--compact">
    <h1><?= esc($myPosts ? 'My notices' : 'All notices') ?></h1>
    <p class="lead">
        <?= $myPosts
            ? 'Everything you have published. Open a notice to read replies.'
            : 'Browse public posts from campus. Use the panel on the left to narrow results.' ?>
    </p>
</div>

<?php if (! empty($search) || ! empty($category)) : ?>
<div class="active-filters" role="status">
    <span class="active-filters-label">Filtered by</span>
    <?php if (! empty($search)) : ?>
        <span class="chip">“<?= esc($search) ?>” <a href="<?= base_url('posts' . ($category ? '?category=' . urlencode($category) : '')) ?>" aria-label="Remove search filter">×</a></span>
    <?php endif; ?>
    <?php if (! empty($category)) : ?>
        <span class="chip"><?= esc(category_label($category)) ?> <a href="<?= base_url('posts' . ($search ? '?q=' . urlencode($search) : '')) ?>" aria-label="Remove category filter">×</a></span>
    <?php endif; ?>
    <a class="clear-filters" href="<?= base_url($myPosts ? 'posts?author=me' : 'posts') ?>">Clear all</a>
</div>
<?php endif; ?>

<div class="board-layout">
    <?= view('partials/board_sidebar', [
        'myPosts'  => $myPosts,
        'search'   => $search ?? null,
        'category' => $category ?? null,
    ]) ?>

    <div class="board-main">
        <div class="results-bar">
            <p class="results-count">
                <span class="results-count-num"><?= esc((string) $total) ?></span>
                <?= (int) $total === 1 ? 'notice' : 'notices' ?>
                <?php if ((int) $total > 0) : ?>
                    <span class="results-page">· Page <?= esc((string) $currentPage) ?></span>
                <?php endif; ?>
            </p>
        </div>

        <?php if (empty($posts)) : ?>
            <div class="card empty-state">
                <p><strong>Nothing matched.</strong> Try another search or category, or post something new.</p>
                <div class="btn-row">
                    <?php if (is_logged_in()) : ?>
                        <a class="btn" href="<?= base_url('posts/create') ?>">Post a notice</a>
                    <?php else : ?>
                        <a class="btn" href="<?= base_url('register') ?>">Register</a>
                        <a class="btn btn-secondary" href="<?= base_url('login') ?>">Sign in</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else : ?>
            <div class="notice-grid" role="feed">
                <?php foreach ($posts as $post) : ?>
                    <?= view('partials/notice_card', ['post' => $post]) ?>
                <?php endforeach; ?>
            </div>
            <div class="pager"><?= $pager->links() ?></div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
