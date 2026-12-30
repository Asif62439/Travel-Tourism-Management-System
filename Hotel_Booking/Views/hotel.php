<?php require __DIR__ . "/header.php"; ?>
<section class="panel">
  <?php if ($booking && (int) $booking["hotel_id"] === (int) $hotel["id"]) { ?>
    <div class="success">
      <h3>Booking confirmed (#<?= e($booking["id"]) ?>)</h3>
      <p>Thank you, <?= e($booking["full_name"]) ?>.
        <?= e($rooms[$booking["room_type"]]["name"]) ?> room,
        <?= e($booking["checkin"]) ?> to <?= e($booking["checkout"]) ?>.
        Total: <?= number_format($booking["total"]) ?> BDT.</p>
    </div>
  <?php } ?>
  <img src="<?= e($hotel["image"]) ?>" alt="<?= e($hotel["name"]) ?>">
  <h3><?= e($hotel["name"]) ?></h3>
  <p><?= e($hotel["city"]) ?> - <?= e($hotel["description"]) ?></p>
  <p>Facilities: <?= e($hotel["facilities"]) ?></p>
  <p><a href="index.php?hotel=<?= e($hotel["slug"]) ?>#booking">Book this hotel</a> |
    <a href="index.php">Back to all hotels</a></p>
</section>
<?php require __DIR__ . "/footer.php"; ?>
