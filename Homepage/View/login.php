<?php
require __DIR__ . '/../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $q = $db->prepare('SELECT id, name, password FROM travelgo_users WHERE email = ?');
    $q->bind_param('s', $email);
    $q->execute();
    $user = $q->get_result()->fetch_assoc();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header('Location: ../index.php');
        exit;
    }
    $error = 'Email or password is incorrect.';
}
require __DIR__ . '/head.php';
?>
    <h2>Login</h2>
    <p class="error"><?= e($error) ?></p>
    <form method="post">
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button class="button">Login</button>
    </form>
    <p><a href="register.php">No account? Register</a></p>
</main></body></html>
