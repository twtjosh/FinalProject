<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="page-header" style="text-align:center;margin-bottom:1.5rem;">
        <h1>Register</h1>
        <p class="lead" style="margin:0 auto;">Create an account to post and reply.</p>
    </div>

    <div class="card auth-card">
        <?php if (! empty($errors)) : ?>
            <div class="errors">
                <?php foreach ($errors as $msg) : ?>
                    <p style="margin:.25rem 0;"><?= esc($msg) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('register') ?>">
            <?= csrf_field() ?>
            <label for="username">Display name</label>
            <input type="text" id="username" name="username" value="<?= esc(old('username') ?? '') ?>" required placeholder="How others see you">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email') ?? '') ?>" required>
            <span class="hint">For sign-in and reply notifications.</span>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="8">
            <span class="hint">Minimum 8 characters.</span>
            <div class="btn-row">
                <button type="submit" style="width:100%;">Create account</button>
            </div>
        </form>
        <p class="meta" style="margin-top:1.5rem;text-align:center;">
            Already registered? <a href="<?= base_url('login') ?>">Sign in</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
