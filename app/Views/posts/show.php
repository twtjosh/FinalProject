<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= view('partials/breadcrumb', ['breadcrumbs' => [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'All notices', 'url' => base_url('posts')],
    ['label' => $post['title']],
]]) ?>

<div class="article-layout">
    <div class="article-main">
        <a class="back-link" href="<?= base_url('posts') ?>">← Back to all notices</a>

        <article class="card article-card">
            <header class="article-header">
                <span class="<?= category_badge_class($post['category'] ?? 'general') ?>"><?= esc(category_label($post['category'] ?? 'general')) ?></span>
                <h1 class="article-title"><?= esc($post['title']) ?></h1>
                <div class="post-author">
                    <?php if (! empty($post['avatar'])) : ?>
                        <img src="<?= base_url('uploads/avatar/' . esc($post['avatar'], 'url')) ?>" alt="">
                    <?php else : ?>
                        <div class="avatar-placeholder"><?= esc(mb_strtoupper(mb_substr($post['username'], 0, 1))) ?></div>
                    <?php endif; ?>
                    <div>
                        <strong><?= esc($post['username']) ?></strong>
                        <time class="meta" datetime="<?= esc($post['created_at'] ?? '', 'attr') ?>"><?= esc(format_notice_date($post['created_at'] ?? '')) ?></time>
                    </div>
                </div>
            </header>
            <div class="article-body"><?= nl2br(esc($post['body'])) ?></div>
            <?php if (! empty($post['attachment'])) : ?>
                <figure class="article-figure">
                    <figcaption class="meta">Attached image</figcaption>
                    <img src="<?= base_url('uploads/post/' . esc($post['attachment'], 'url')) ?>" alt="Attachment for this notice">
                </figure>
            <?php endif; ?>
        </article>

        <section class="card" id="replies">
            <div class="section-title">
                <h2>Replies</h2>
                <span class="reply-count"><?= count($comments) ?></span>
            </div>

            <?php if (empty($comments)) : ?>
                <p class="empty-inline">No replies yet.</p>
            <?php else : ?>
                <div class="reply-list">
                    <?php foreach ($comments as $comment) : ?>
                        <article class="reply">
                            <header class="reply-header">
                                <strong><?= esc($comment['username']) ?></strong>
                                <time class="meta" datetime="<?= esc($comment['created_at'] ?? '', 'attr') ?>"><?= esc(format_notice_date($comment['created_at'] ?? '')) ?></time>
                            </header>
                            <p class="reply-body"><?= esc($comment['body'], 'html') ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if (is_logged_in()) : ?>
        <section class="card reply-form-card">
            <h2>Add a reply</h2>
            <p class="meta">The author is emailed when someone else replies.</p>
            <form method="post" action="<?= base_url('posts/' . $post['id'] . '/comment') ?>">
                <?= csrf_field() ?>
                <label for="body">Message</label>
                <textarea id="body" name="body" rows="5" required placeholder="Write your reply…"></textarea>
                <div class="btn-row">
                    <button type="submit">Post reply</button>
                </div>
            </form>
        </section>
        <?php else : ?>
        <div class="card guest-reply-prompt">
            <p>Sign in to reply to this notice.</p>
            <div class="btn-row">
                <a class="btn" href="<?= base_url('login') ?>">Sign in</a>
                <a class="btn btn-secondary" href="<?= base_url('register') ?>">Register</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
