<?php require_once __DIR__ . "/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #111b2b;
            color: #eef3fa;
            font-family: Arial, sans-serif;
            line-height: 1.5;
        }
        header {
            background: #0d1523;
            border-bottom: 1px solid #34455e;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: auto;
        }
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 0;
            gap: 16px;
            flex-wrap: wrap;
        }
        a { color: inherit; text-decoration: none; }
        a:focus-visible { outline: 2px solid #d5f65a; outline-offset: 4px; }
        .logo {
            color: #d5f65a;
            font-size: 26px;
            font-weight: bold;
        }
        .menu {
            display: flex;
            align-items: center;
            gap: 22px;
        }
        .button {
            display: inline-block;
            background: #d5f65a;
            color: #111b2b;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }
        .button:hover { background: #e5ff91; }
        .intro {
            text-align: center;
            padding: 65px 0 38px;
        }
        h1 { margin: 0 0 10px; font-size: 38px; }
        p { color: #b6c4d6; margin: 0; }
        .services {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            padding-bottom: 55px;
        }
        .service {
            flex: 1 1 250px;
            padding: 24px;
            background: #18283e;
            border: 1px solid #34455e;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .service h2 { font-size: 22px; margin: 0 0 10px; }
        .service p { margin: 0 0 24px; flex: 1; }
        @media (max-width: 600px) {
            .menu { gap: 12px; font-size: 14px; }
            .intro { padding: 38px 0 28px; }
            h1 { font-size: 30px; }
        }
    </style>
</head>
<body>
    <header>
        <nav class="container">
            <a class="logo" href="#home">TravelGo</a>
            <div class="menu">
                <a href="#home">Home</a>
                <?php if (isset($_SESSION["id"])) { ?>
                    <a href="View/dashboard.php"><?= isAdmin() ? "Dashboard" : "My Profile" ?></a>
                    <form action="Controller/logout.php" method="post" style="margin:0">
                        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                        <button class="button" style="border:0;cursor:pointer">Logout</button>
                    </form>
                <?php } else { ?>
                    <a href="View/login.php">Login</a>
                    <a class="button" href="View/register.php">Register</a>
                <?php } ?>
            </div>
        </nav>
    </header>

    <main class="container" id="home">
        <section class="intro">
            <h1>Welcome to TravelGo</h1>
            <p>Book your hotel, tour package and transport in one place.</p>
        </section>

        <section class="services" aria-label="Travel services">
            <div class="service">
                <h2>Hotel Booking</h2>
                <p>Find and book a hotel for your stay.</p>
                <a class="button" href="<?= isset($_SESSION["id"]) ? "../Hotel_Booking/index.php" : "View/register.php" ?>">Browse Hotels</a>
            </div>
            <div class="service">
                <h2>Tour Packages</h2>
                <p>Explore local and international tour packages.</p>
                <a class="button" href="<?= isset($_SESSION["id"]) ? "../travel-app/index.php" : "View/register.php" ?>">View Packages</a>
            </div>
            <div class="service">
                <h2>Transport Booking</h2>
                <p>Book your bus, train or flight.</p>
                <a class="button" href="<?= isset($_SESSION["id"]) ? "../Transport_Booking/View/transport.php" : "View/register.php" ?>">Book Transport</a>
            </div>
        </section>
    </main>
</body>
</html>
