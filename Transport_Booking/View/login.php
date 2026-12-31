<?php
require_once __DIR__ . "/../auth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$username = $_SESSION["LoginUsername"] ?? textInput($_COOKIE, "RememberedUsername");
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginUsername"]);
require __DIR__ . "/header.php";
?>
<h2>Login</h2>
<p class="error"><?= e($loginError) ?></p>
<p><?= e($loginMessage) ?></p>
<form action="../Controller/loginValidation.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <fieldset>
        <legend>Log in to book your trip</legend>
        <div><label for="loginName">Username:</label>
            <input type="text" id="loginName" name="username" value="<?= e($username) ?>"></div>
        <br>
        <div><label for="loginPassword">Password:</label>
            <input type="password" id="loginPassword" name="password"></div>
        <br>
        <label><input type="checkbox" name="rememberUsername"> Remember my username</label>
        <br>
        <button type="submit">Login</button>
    </fieldset>
</form>
<?php require __DIR__ . "/footer.php"; ?>
