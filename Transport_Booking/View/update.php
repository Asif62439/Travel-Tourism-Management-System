<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Booking.php";

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    die("Invalid booking ID.");
}
$booking = $booking ?? getBookingForUser($id, $_SESSION["UserId"]);
if (!$booking) {
    die("Booking not found.");
}

$message = $message ?? "";
require __DIR__ . "/header.php";
?>

<h2>Update Booking</h2>
<p class="error"><?= e($message) ?></p>

<form action="../Controller/update.php?id=<?= e($id) ?>" method="post">

    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label>Travel Date
        <input type="date" name="travelDate" value="<?= e($booking["travel_date"]) ?>" required>           
    </label>

    <label>Number of Passengers
        <input type="number" name="passengers" min="1" max="5"
            value="<?= e($booking["passengers"]) ?>" required>
    </label>

    <label>Passenger Name
        <input type="text" name="fullName"  value="<?= e($booking["full_name"]) ?>" required>          
    </label>

    <label>Email
        <input type="email" name="email" value="<?= e($booking["email"]) ?>" required>           
    </label>

    <label>Phone
        <input type="text" name="phone"  value="<?= e($booking["phone"]) ?>" required>           
    </label>

    <button type="submit">Update Booking</button>
    <a href="../View/dashboard.php">Cancel</a>

</form>

<?php require __DIR__ . "/footer.php"; ?>
