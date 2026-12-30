<?php require __DIR__ . "/header.php"; ?>
<section class="panel">
  <h3>Admin Login</h3>
  <?php if ($error !== "") { ?><p class="error-message"><?= e($error) ?></p><?php } ?>
  <form action="index.php?action=login" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <p><label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e($username) ?>" required></p>
    <p><label for="password">Password</label>
      <input type="password" id="password" name="password" required></p>
    <p><button type="submit">Log in</button></p>
  </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
