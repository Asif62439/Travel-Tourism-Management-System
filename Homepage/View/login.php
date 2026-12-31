<?php
require_once "../auth.php";
$msg = $_SESSION["message"] ?? "";
$loginError = $_SESSION["LoginError"] ?? "";
$remembered = input($_COOKIE, "RememberedUsername");
$username = $_SESSION["LoginUsername"] ?? $remembered;
unset($_SESSION["message"], $_SESSION["LoginError"], $_SESSION["LoginUsername"]);
require "header.php";
?>

    <h2>Login</h2>
    <p><?= e($msg) ?></p>
    <p class="error"><?= e($loginError) ?></p>
    <form action="../Controller/login.php" method="post">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <label>Username:</label>
        <input type="text" name="username" value="<?= e($username) ?>" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <div class="terms">
            <input type="checkbox" id="remember" name="RememberUsername"
                <?= $remembered !== "" ? "checked" : "" ?>>
            <label for="remember">Remember username</label>
        </div>
        <button>Login</button>
    </form>
</main>
<?php require "footer.php"; ?>