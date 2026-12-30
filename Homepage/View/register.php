<?php
require __DIR__ . '/../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $error = 'Enter your name, a valid email and a password of at least 6 characters.';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        try {
            $q = $db->prepare('INSERT INTO travelgo_users (name, email, password) VALUES (?, ?, ?)');
            $q->bind_param('sss', $name, $email, $hash);
            $q->execute();
            header('Location: login.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $error = 'This email is already registered. Please log in.';
        }
    }
}
require __DIR__ . '/head.php';
?>
    <h2>Register</h2>
    <p class="error"><?= e($error) ?></p>
    <form method="post">
        <label>Name <input name="name" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" minlength="6" required></label>
        <button class="button">Register</button>
    </form>
    <p><a href="login.php">Already registered? Login</a></p>
</main></body></html>
