<?php require __DIR__ . "/admin-header.php"; ?>
<main class="wrap admin-page">
    <h1><?= $setup ? "Create admin account" : "Admin login" ?></h1>
    <form method="post" action="admin.php?action=login" class="panel">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <?php if ($error !== ""): ?><p class="field-error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <p>
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50" value="<?= e($username) ?>" autocomplete="username" required>
        </p>
        <p>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" maxlength="72" <?= $setup ? 'minlength="8"' : "" ?> autocomplete="<?= $setup ? "new-password" : "current-password" ?>" required>
        </p>
        <?php if ($setup): ?>
        <p>
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </p>
        <small>Set a password of at least 8 characters for your admin account.</small>
        <?php else: ?>
        <p><label class="checkline"><input type="checkbox" name="new_recovery_code" value="1"> Issue a new recovery code</label></p>
        <?php endif; ?>
        <button class="btn primary" type="submit"><?= $setup ? "Create account" : "Log in" ?></button>
    </form>
    <?php if (!$setup): ?>
    <p><a href="admin.php?action=recover">Forgot Account?</a></p>
    <?php endif; ?>
</main>
</body>
</html>
