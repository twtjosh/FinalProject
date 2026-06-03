<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?= view('partials/breadcrumb', ['breadcrumbs' => [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Community stats'],
]]) ?>

<div class="page-header">
    <h1>Board statistics</h1>
    <p class="lead">Member count, notices, and replies on this site.</p>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <span class="num"><?= esc((string) $totals['users']) ?></span>
        <span class="lbl">Members</span>
    </div>
    <div class="stat-box">
        <span class="num"><?= esc((string) $totals['posts']) ?></span>
        <span class="lbl">Notices</span>
    </div>
    <div class="stat-box">
        <span class="num"><?= esc((string) $totals['comments']) ?></span>
        <span class="lbl">Replies</span>
    </div>
</div>

<div class="card">
    <h2>Top contributors</h2>
    <p class="meta" style="margin-top:0;">Members with the most published notices.</p>
    <?php if (empty($stats)) : ?>
        <div class="empty-state"><p>No activity recorded yet.</p></div>
    <?php else : ?>
    <table class="data" style="margin-top:1.25rem;">
        <thead>
            <tr>
                <th>Member</th>
                <th>Notices</th>
                <th>Last active</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($stats as $row) : ?>
            <tr>
                <td><strong style="color:var(--brand);"><?= esc($row['username']) ?></strong></td>
                <td><?= esc((string) $row['post_count']) ?></td>
                <td class="meta"><?= esc($row['latest_post'] ?? '—') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="btn-row">
    <a class="btn" href="<?= base_url('posts') ?>">Browse notices</a>
</div>
<?= $this->endSection() ?>
