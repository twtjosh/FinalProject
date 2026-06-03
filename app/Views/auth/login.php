<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="page-header" style="text-align:center;margin-bottom:1.5rem;">
        <h1>Sign in</h1>
        <p class="lead" style="margin:0 auto;">Required to post notices and replies.</p>
    </div>

    <div class="card auth-card">
        <?php if (! empty($error)) : ?>
            <div class="flash flash-error"><?= esc($error) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= esc($email ?? '') ?>" required autocomplete="email">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
            <div class="btn-row">
                <button type="submit" style="width:100%;">Sign in</button>
            </div>
        </form>
        <p class="meta" style="margin-top:1.5rem;text-align:center;">
            No account? <a href="<?= base_url('register') ?>">Create one free</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
