<?php $theme = textInput($_COOKIE, "theme") === "light" ? "light" : "dark"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hotel Booking | Tourism Website</title>
  <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT5zA_yFExuYFUkY0PPjOB2xXJ56_y3CflqjJsXMlQ5Cg&s=10">
  <link rel="stylesheet" href="assets/style.css">
  <?php if (!empty($useFormScript)) { ?>
    <script src="assets/script.js" defer></script>
  <?php } ?>
  <script src="assets/app.js" defer></script>
</head>
<body class="<?= $theme ?>">
  <nav>
    <a href="../Homepage/index.php">Home</a>
    <a href="index.php#hotel-list">Hotels</a>
    <a href="index.php#rooms">Rooms</a>
    <a href="index.php#booking">Book Now</a>
    <a href="https://parjatan.gov.bd/" target="_blank" rel="noopener noreferrer">Bangladesh Parjatan Corporation</a>
    <a href="index.php?action=login">Admin</a>
    <button type="button" id="themeToggle">Light / Dark</button>
  </nav>
  <h1>TravelGo</h1>
  <main>
