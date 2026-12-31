<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TravelGo</title>
<link rel="stylesheet" href="../assets/web.css?v=3"><script src="../assets/scripts.js" defer></script>
</head>
<body>
<h1 class="class1">TravelGo 🌍</h1><h2 class="class2">START YOUR JOURNEY</h2><p id="para1">Explore • Discover • Travel</p>
<nav>
<a href="../index.php">Home</a>
<?php if (isset($_SESSION["id"])) { ?>
<a href="dashboard.php">Dashboard</a>
<form action="../Controller/logout.php" method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>"><button>Logout</button></form>
<?php } else { ?><a href="register.php">Register</a> <a href="login.php">Login</a><?php } ?>
</nav>
