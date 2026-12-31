
<?php
require_once __DIR__ . "/../auth.php";
$errors = $errors ?? [];

$name = $name ?? "";
$username = $username ?? "";
$email = $email ?? "";
$phone = $phone ?? "";

require __DIR__ . "/header.php";
?>

<h2>Register</h2>

<p class="error"><?= e($errors["Form"] ?? "") ?></p>

<form action="../Controller/registerValidation.php"
    method="post" id="registerForm"
    onsubmit="return validateForm()" novalidate>

    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <fieldset>
        <legend>Create your account</legend>

        <div>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name"
                value="<?= e($name) ?>">
            <span class="error" id="nameError"><?= e($errors["name"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username"
                value="<?= e($username) ?>">
            <span id="usernameMessage"></span>
            <span class="error" id="usernameError"><?= e($errors["username"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                value="<?= e($email) ?>">
            <span class="error" id="emailError"><?= e($errors["email"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone"
                value="<?= e($phone) ?>">
            <span class="error" id="phoneError"><?= e($errors["phone"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <span class="error" id="passwordError"><?= e($errors["password"] ?? "") ?></span>
        </div>
        <br>

        <button type="submit">Register</button>

    </fieldset>
</form>

<?php require __DIR__ . "/footer.php"; ?>
