<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= view('partials/breadcrumb', ['breadcrumbs' => [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'All notices', 'url' => base_url('posts')],
    ['label' => 'New notice'],
]]) ?>

<div class="page-header">
    <h1>Publish a notice</h1>
    <p class="lead">Share an announcement, event, or update. Choose the right category so others can discover it.</p>
</div>

<div class="card" style="max-width:640px;">
    <?php if (! empty($errors)) : ?>
        <div class="errors">
            <?php foreach ($errors as $msg) : ?>
                <p style="margin:.25rem 0;"><?= esc($msg) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= base_url('posts/create') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label for="category">Category</label>
        <select id="category" name="category" required>
            <?php foreach ($categories as $slug => $label) : ?>
                <option value="<?= esc($slug, 'attr') ?>" <?= old('category', 'general') === $slug ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="hint">Helps students filter the board.</span>

        <label for="title">Headline</label>
        <input type="text" id="title" name="title" value="<?= esc(old('title') ?? '') ?>" required placeholder="Clear, descriptive title">

        <label for="body">Details</label>
        <textarea id="body" name="body" rows="8" required placeholder="When, where, contact information, and any important details…"><?= esc(old('body') ?? '') ?></textarea>

        <label for="attachment">Flyer or image</label>
        <input type="file" id="attachment" name="attachment" accept="image/jpeg,image/png">
        <span class="hint">Optional · JPEG or PNG · Max 2 MB</span>

        <div class="btn-row">
            <button type="submit">Publish</button>
            <a class="btn btn-secondary" href="<?= base_url('posts') ?>">Cancel</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
