<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= view('partials/breadcrumb', ['breadcrumbs' => [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Account'],
]]) ?>

<div class="page-header">
    <h1>Your account</h1>
    <p class="lead">Manage your profile. Your photo appears on notices you publish.</p>
</div>

<div class="card">
    <div class="post-author" style="margin:0 0 1.5rem;">
        <?php if (! empty($user['avatar'])) : ?>
            <img src="<?= base_url('uploads/avatar/' . esc($user['avatar'], 'url')) ?>" alt="">
        <?php else : ?>
            <div class="avatar-placeholder"><?= esc(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?></div>
        <?php endif; ?>
        <div>
            <p style="margin:0;font-size:1.2rem;font-weight:600;"><?= esc($user['username']) ?></p>
            <p class="meta" style="margin:0.25rem 0 0;"><?= esc($user['email']) ?></p>
        </div>
    </div>
    <div class="btn-row" style="margin:0;">
        <a class="btn btn-secondary" href="<?= base_url('posts?author=me') ?>">My notices</a>
        <a class="btn" href="<?= base_url('posts/create') ?>">New notice</a>
    </div>
</div>

<div class="card" style="max-width:480px;">
    <h2>Profile photo</h2>
    <p class="meta" style="margin-top:0;">Shown on your published notices.</p>
    <form method="post" action="<?= base_url('profile') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label for="avatar">Upload image</label>
        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png" required>
        <span class="hint">JPEG or PNG · Max 2 MB</span>
        <div class="btn-row">
            <button type="submit">Save photo</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
