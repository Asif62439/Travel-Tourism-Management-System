<?php
require __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$q = $db->prepare('SELECT name, email, created_at FROM travelgo_users WHERE id = ?');
$q->bind_param('i', $_SESSION['user_id']);
$q->execute();
$user = $q->get_result()->fetch_assoc();
if (!$user) { header('Location: logout.php'); exit; }
require __DIR__ . '/head.php';
?>
    <h2>My Profile</h2>
    <p>Name: <?= e($user['name']) ?></p>
    <p>Email: <?= e($user['email']) ?></p>
    <p>Joined: <?= e(date('d M Y', strtotime($user['created_at']))) ?></p>
    <p><br><a class="button" href="logout.php">Logout</a></p>
</main></body></html>
