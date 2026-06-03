<?php

<aside class="board-sidebar" aria-label="Search and filters">
    <div class="sidebar-block">
        <h2 class="sidebar-heading">Search</h2>
        <form method="get" action="<?= base_url('posts') ?>" class="search-form">
            <?php if ($myPosts) : ?>
                <input type="hidden" name="author" value="me">
            <?php endif; ?>
            <?php if (! empty($category) && ! $myPosts) : ?>
                <input type="hidden" name="category" value="<?= esc($category, 'attr') ?>">
            <?php endif; ?>
            <label class="visually-hidden" for="q">Search notices</label>
            <input type="search" id="q" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Search titles…" autocomplete="off">
            <button type="submit" class="btn btn-block">Search</button>
        </form>
    </div>

    <?php if (! $myPosts) : ?>
    <div class="sidebar-block">
        <h2 class="sidebar-heading">Category</h2>
        <ul class="sidebar-nav">
            <li>
                <a href="<?= base_url('posts' . (! empty($search) ? '?q=' . urlencode($search) : '')) ?>" class="<?= empty($category) ? 'is-active' : '' ?>">All categories</a>
            </li>
            <?php foreach (post_categories() as $slug => $label) : ?>
                <?php
                $params = array_filter(['q' => $search ?? '', 'category' => $slug]);
                $url    = base_url('posts') . ($params ? '?' . http_build_query($params) : '');
                ?>
                <li>
                    <a href="<?= $url ?>" class="<?= ($category ?? '') === $slug ? 'is-active' : '' ?>"><?= esc($label) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if (is_logged_in()) : ?>
    <div class="sidebar-block sidebar-cta">
        <a class="btn btn-block" href="<?= base_url('posts/create') ?>">Post a notice</a>
    </div>
    <?php endif; ?>
</aside>
