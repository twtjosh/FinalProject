<?php
$cat = $post['category'] ?? 'general';
?>
<a class="notice-card <?= category_stripe_class($cat) ?>" href="<?= base_url('posts/' . $post['id']) ?>">
    <div class="notice-card-top">
        <span class="<?= category_badge_class($cat) ?>"><?= esc(category_label($cat)) ?></span>
        <time class="meta" datetime="<?= esc($post['created_at'] ?? '', 'attr') ?>"><?= esc(format_notice_date($post['created_at'] ?? '')) ?></time>
    </div>
    <h3><?= esc($post['title']) ?></h3>
    <?php if (! empty($post['body'])) : ?>
        <p class="excerpt"><?= esc(post_excerpt($post['body'])) ?></p>
    <?php endif; ?>
    <p class="notice-card-byline">Posted by <?= esc($post['username']) ?></p>
</a>
