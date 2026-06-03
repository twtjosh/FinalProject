<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif;">
    <h2>New reply on your notice</h2>
    <p><strong><?= esc($postTitle, 'html') ?></strong></p>
    <p><?= esc($preview, 'html') ?></p>
    <p><a href="<?= esc($postUrl, 'attr') ?>">View the full conversation</a></p>
    <p>— Campus Bulletin Board</p>
</body>
</html>
