<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoreline — Package administration</title>
    <link rel="stylesheet" href="assets/tourstyle.css?v=12">
    <link rel="stylesheet" href="assets/admin.css?v=24">
</head>
<body>
<header class="top">
    <div class="wrap bar">
        <a class="brand" href="admin.php">◈ Shoreline Admin</a>
        <nav class="nav">
            <a href="index.php">Tour website</a>
            <?php if (isTourAdmin()): ?>
            <form method="post" action="admin.php?action=logout">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="btn secondary">Log out</button>
            </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
