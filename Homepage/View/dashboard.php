<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Tourist.php";

$me = getTourist($_SESSION["id"]);
if (!$me) { die("Account no longer exists. Log out and register again."); }

$isAdmin = isAdmin();
if ($isAdmin) {
    $search = input($_GET, "search");
    $tourists = getTourists($search);
}
$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
require __DIR__ . "/header.php";
?>
<main class="card wide">
<h2>Welcome, <?= e($me["username"]) ?></h2>
<p><?= e($message) ?></p>

<?php if ($isAdmin) { ?>
    <h3>Registered Tourists</h3>
    <form action="dashboard.php" method="get">
        <label>Search by name or username</label>
        <input type="text" id="search" name="search" maxlength="100"
            value="<?= e($search) ?>">
        <button type="submit">Search</button>
        <a href="dashboard.php">Show all</a>
    </form>
    <div id="results" aria-live="polite"></div>

    <div class="scroll">
    <table>
        <tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th>
            <th>Destination</th>
            <th>Address</th><th>Hotel</th><th>Transport</th><th>Budget</th><th>Actions</th></tr>
        <?php foreach ($tourists as $row) { ?>
            <tr>
                <td><?= e($row["id"]) ?></td>
                <td><?= e($row["name"]) ?></td>
                <td><?= e($row["username"]) ?></td>
                <td><?= e($row["email"]) ?></td>
                <td><?= e($row["destination"]) ?></td>
                <td><?= e(implode(", ", array_filter([$row["address"], $row["city"], $row["country"]])) ?: "-") ?></td>
                <td><?= e($row["hotel_type"] ?? "-") ?></td>
                <td><?= e($row["transport_type"] ?? "-") ?></td>
                <td><?= e($row["budget"] ?? "-") ?></td>
                <td>
                    <a href="update.php?id=<?= e($row["id"]) ?>">Edit</a>
                    <form action="../Controller/delete.php" method="post"
                        onsubmit="return confirm('Delete this tourist?')">
                        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                        <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    </div>
<?php } else { ?>
    <h3>My Profile</h3>
    <p>Name: <?= e($me["name"]) ?></p>
    <p>Email: <?= e($me["email"]) ?></p>
    <p>Age: <?= e($me["age"]) ?></p>
    <p>Gender: <?= e($me["gender"]) ?></p>
    <p>Destination: <?= e($me["destination"]) ?></p>
    <p>Travel type: <?= e($me["travel_type"]) ?></p>
    <p>Travel date: <?= e($me["travel_date"]) ?></p>
    <p>Emergency contact: <?= e($me["contact_name"]) ?> (<?= e($me["relationship"]) ?>)</p>
    <p>Phone: <?= e($me["phone"]) ?></p>
    <p>Address: <?= e(implode(", ", array_filter([$me["address"], $me["city"], $me["country"]])) ?: "-") ?></p>
    <p>Hotel type: <?= e($me["hotel_type"] ?? "-") ?></p>
    <p>Transport: <?= e($me["transport_type"] ?? "-") ?></p>
    <p>Budget: <?= e($me["budget"] ?? "-") ?></p>
<?php } ?>
</main>
<?php require __DIR__ . "/footer.php"; ?>