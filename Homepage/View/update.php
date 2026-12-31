<?php
require_once "../auth.php"; requireAdmin(); require_once "../Model/Tourist.php";
$t = getTourist((int)input($_GET, "id")); if (!$t || $t["role"] !== "tourist") exit("Tourist not found.");
require "header.php"; ?>
<main class="card"><h2>Edit tourist</h2>
<form action="../Controller/admin.php" method="post">
<input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= (int)$t["id"] ?>">
<label>Name:</label><input type="text" name="name" value="<?= e($t["name"]) ?>">
<label>Destination:</label><select name="destination"><?php foreach (DESTINATIONS as $d) { ?><option <?= $d === $t["destination"] ? "selected" : "" ?>><?= e($d) ?></option><?php } ?></select>
<button name="action" value="update">Update</button>
</form></main>
<?php require "footer.php"; ?>
