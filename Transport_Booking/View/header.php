
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo-Transport Booking</title>
    <link rel="icon" href="https://img.magnific.com/premium-vector/travel-agency-modern-abstract-logo-illustration_291137-275.jpg?semt=ais_hybrid&w=740&q=80">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/theme.css">
    <script src="../assets/validation.js" defer></script>
</head>
<body>
<header>
    <div class="logo">
        <h1>TravelGo</h1>
        <p>Explore • Discover • Travel</p>
    </div>

    <nav>
        <a href="../../Homepage/index.php">Home</a>
        <a href="../View/transport.php"
           class="<?= $currentPage == 'transport.php' ? 'active' : '' ?>">Transport</a>

        <?php if (isset($_SESSION["UserId"])) { ?>

            <a href="../View/dashboard.php"
               class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">My Profile</a>

        <form action="../Controller/logout.php" method="post" style="display:inline">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit">Logout</button>
        </form>

        <?php } else { ?>

            <a href="../View/register.php"
               class="<?= $currentPage == 'register.php' ? 'active' : '' ?>">Register</a>
            <a href="../View/login.php"
               class="<?= $currentPage == 'login.php' ? 'active' : '' ?>">Login</a>
        <?php } ?>

    </nav>
</header>
