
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

<table class="profile-table">
    <tr>
        <th>Information</th>
        <th>Details</th>
    </tr>

    <tr>
        <td>Full Name</td>
        <td><?= e($user["name"]) ?></td>
    </tr>

    <tr>
        <td>Username</td>
        <td><?= e($user["username"]) ?></td>
    </tr>

    <tr>
        <td>Password</td>
        <td>********</td>
    </tr>

    <tr>
        <td>Email</td>
        <td><?= e($user["email"]) ?></td>
    </tr>

    <tr>
        <td>Phone Number</td>
        <td><?= e($user["phone"]) ?></td>
    </tr>

    <tr>
        <td>Actions</td>
        <td>
            <a href="../Controller/profile.php">Edit Profile</a>

            <form action="../Controller/delete.php" method="post"
                onsubmit="return confirm('Are you sure you want to delete your account and all your bookings?');">

                <input type="hidden" name="csrf"
                    value="<?= e(csrfToken()) ?>">

                <button type="submit">Delete Account</button>
            </form>
        </td>
    </tr>
</table>
<h3>My Booking Information</h3>

<div class="booking-list">

<?php if ($bookings->num_rows === 0) { ?>
    <p>You have no bookings yet.</p>
<?php } ?>

<?php while ($row = $bookings->fetch_assoc()) { ?>

    <div class="booking-item">

        <h4>Booking No: <?= e($row["id"]) ?></h4>

        <p><strong>Transport:</strong>
            <?= e($row["transport_type"]) ?></p>

        <p><strong>Class:</strong>
            <?= e($row["transport_class"]) ?></p>

        <p><strong>From:</strong>
            <?= e($row["from_city"]) ?></p>

        <p><strong>To:</strong>
            <?= e($row["to_city"]) ?></p>

        <p><strong>Travel Date:</strong>
            <?= e($row["travel_date"]) ?></p>

        <p><strong>Passengers:</strong>
            <?= e($row["passengers"]) ?></p>

        <p><strong>Payment:</strong>
            <?= e($row["payment"]) ?></p>

    </div>

<?php } ?>

</div>
<p><a href="../View/transport.php">Book a trip</a></p>

<?php require __DIR__ . "/footer.php"; ?>
