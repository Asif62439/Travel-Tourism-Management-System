<?php require __DIR__ . "/admin-header.php"; ?>
<main class="wrap admin-page">
    <h1>Recover Admin Account</h1>
    <?php if ($hasRecovery): ?>
    <form method="post" action="admin.php?action=recover" class="panel">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <?php if ($error !== ""): ?><p class="field-error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <p>
            <label for="recovery_code">Recovery Code</label>
            <input id="recovery_code" name="recovery_code" type="password" maxlength="48" autocomplete="off" required>
        </p>
        <p>
            <label for="username">New Username</label>
            <input id="username" name="username" type="text" minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+" value="<?= e($username) ?>" autocomplete="username" required>
        </p>
        <p>
            <label for="password">New Password</label>
            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </p>
        <p>
            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </p>
        <button class="btn primary" type="submit">Reset Account</button>
    </form>
    <?php else: ?>
    <p class="panel">No recovery code has been issued for this account yet. Log in with your existing credentials to create one. If those are lost, the local database owner must reset the admin account.</p>
    <?php endif; ?>
    <p><a href="admin.php">Back to Admin Login</a></p>
</main>
</body>
</html>
