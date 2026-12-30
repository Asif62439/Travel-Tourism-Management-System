<?php require __DIR__ . "/admin-header.php"; ?>
<main class="wrap admin-page">
    <h1><?= $afterReset ? "Account reset successfully" : "Save your Recovery Code" ?></h1>
    <section class="panel">
        <p>Keep this code somewhere safe. It can reset your admin username and password. It is shown only now.</p>
        <?php if ($afterReset): ?><p>Your previous recovery code no longer works.</p><?php endif; ?>
        <p>
            <label for="saved_recovery_code">Recovery Code</label>
            <input id="saved_recovery_code" type="text" value="<?= e($displayCode) ?>" readonly autocomplete="off">
        </p>
        <p><button class="btn secondary" type="button" onclick="document.getElementById('saved_recovery_code').select();">Select code to copy</button></p>
        <a class="btn primary" href="admin.php"><?= $afterReset ? "Log in with new credentials" : "Continue to dashboard" ?></a>
    </section>
</main>
</body>
</html>
