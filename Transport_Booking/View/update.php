
<?php
require_once __DIR__ . "/../auth.php";

require __DIR__ . "/header.php";
?>

<h2>Update My Profile</h2>

<p class="error"><?= e($message ?? "") ?></p>

<form action="../Controller/profile.php"
    method="post" id="profileUpdateForm">

    <input type="hidden" name="csrf"
        value="<?= e(csrfToken()) ?>">

    <fieldset>
        <legend>Edit Account Information</legend>

        <div>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name"
                value="<?= e($user["name"]) ?>" required>
            <span class="error">
                <?= e($errors["name"] ?? "") ?>
            </span>
        </div>

        <br>

        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username"
                value="<?= e($user["username"]) ?>" required>
            <span class="error">
                <?= e($errors["username"] ?? "") ?>
            </span>
        </div>

        <br>

        <div>
            <label for="password">New Password:</label>
            <input type="password" id="password" name="password"
                placeholder="Leave blank to keep current password">
            <span class="error">
                <?= e($errors["password"] ?? "") ?>
            </span>
        </div>

        <br>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                value="<?= e($user["email"]) ?>" required>
            <span class="error">
                <?= e($errors["email"] ?? "") ?>
            </span>
        </div>

        <br>

        <div>
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone"
                value="<?= e($user["phone"]) ?>" required>
            <span class="error">
                <?= e($errors["phone"] ?? "") ?>
            </span>
        </div>

        <br>

        <button type="submit">Update</button>

        <a href="../View/dashboard.php">Cancel</a>

    </fieldset>

</form>

<?php require __DIR__ . "/footer.php"; ?>
