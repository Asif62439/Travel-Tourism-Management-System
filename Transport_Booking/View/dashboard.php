
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/User.php";
require_once __DIR__ . "/../Model/Booking.php";

$user = getUser($_SESSION["UserId"]);

if (!$user) {
    die("Account no longer exists. Log out and register again.");
}

$bookings = getUserBookings($_SESSION["UserId"]);

$message = $_SESSION["DashboardMessage"] ?? "";
unset($_SESSION["DashboardMessage"]);

require __DIR__ . "/header.php";
?>

<h2>Welcome, <?= e($_SESSION["Username"]) ?></h2>
<p><?= e($message) ?></p>

<h3>My Profile</h3>
<p>Name: <?= e($user["name"]) ?></p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Phone: <?= e($user["phone"]) ?></p>

<h3>My Bookings</h3>

<label for="bookingSearch">Search your bookings</label>
<input type="text" id="bookingSearch" >

<div id="searchResults" aria-live="polite"></div>

<table border="1" cellpadding="6">
    <tr>
        <th>No</th>
        <th>Transport</th>
        <th>Class</th>
        <th>From</th>
        <th>To</th>
        <th>Date</th>
        <th>Passengers</th>
        <th>Payment</th>
        <th>Actions</th>
    </tr>
 <?php while ($row = $bookings->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?= e($row["transport_type"]) ?></td>
            <td><?= e($row["transport_class"]) ?></td>
            <td><?= e($row["from_city"]) ?></td>
            <td><?= e($row["to_city"]) ?></td>
            <td><?= e($row["travel_date"]) ?></td>
            <td><?= e($row["passengers"]) ?></td>
            <td><?= e($row["payment"]) ?></td>
            <td>
             <a href="../Controller/update.php?id=<?= e($row["id"]) ?>"> Edit</a>
                <form action="../Controller/delete.php" method="post"
                    onsubmit="return confirm('Are you sure you want to delete this booking?');">
                    <input type="hidden" name="csrf"
                        value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id"
                        value="<?= e($row["id"]) ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
<?php } ?>
</table>
<p><a href="../View/transport.php">Book a trip</a></p>

<?php require __DIR__ . "/footer.php"; ?>
