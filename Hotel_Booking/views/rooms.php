<?php require __DIR__ . "/header.php"; ?>
<section class="panel wide">
  <h3>Manage Room Types</h3>
  <form action="index.php?action=logout" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <p>Logged in as <?= e($_SESSION["Admin"]["username"]) ?> <button type="submit">Log out</button></p>
  </form>
  <?php if ($message !== "") { ?><p><strong><?= e($message) ?></strong></p><?php } ?>

  <table>
    <tr><th>Name</th><th>Beds</th><th>Guests</th><th>Price</th><th>Facilities</th><th>Actions</th></tr>
    <?php foreach ($rooms as $key => $room) { ?>
      <tr><td><?= e($room["name"]) ?></td><td><?= e($room["beds"]) ?></td>
        <td><?= e($room["max_guests"]) ?></td><td><?= e($room["price"]) ?></td>
        <td><?= e($room["facilities"]) ?></td>
        <td><a href="index.php?action=rooms&amp;edit=<?= e($key) ?>">Edit</a>
          <form action="index.php?action=room-delete" method="post"
            onsubmit="return confirm('Delete this room type?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="room_key" value="<?= e($key) ?>">
            <button type="submit">Delete</button>
          </form></td></tr>
    <?php } ?>
  </table>

  <h3><?= $editKey === "" ? "Add Room Type" : "Edit Room Type" ?></h3>
  <form action="index.php?action=room-save&amp;edit=<?= e($editKey) ?>" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <?php $labels = ["name" => "Name", "beds" => "Beds", "max_guests" => "Max guests",
      "price" => "Price (BDT)", "facilities" => "Facilities"]; ?>
    <?php foreach ($labels as $field => $label) { ?>
      <p><label for="<?= $field ?>"><?= $label ?></label>
        <input type="text" id="<?= $field ?>" name="<?= $field ?>" value="<?= e($old[$field] ?? "") ?>">
        <?php if (isset($errors[$field])) { ?>
          <span class="error-message"><?= e($errors[$field]) ?></span><?php } ?></p>
    <?php } ?>
    <p><button type="submit">Save</button> <a href="index.php?action=rooms">Cancel</a></p>
  </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
