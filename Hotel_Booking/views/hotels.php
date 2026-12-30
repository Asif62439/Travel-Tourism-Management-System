<?php
$useFormScript = true;
require __DIR__ . "/header.php";

function value($old, $key) { return e($old[$key] ?? ""); }
function errorText($errors, $key) {
    if (isset($errors[$key])) {
        echo '<span class="error-message">' . e($errors[$key]) . '</span>';
    }
}
?>
<section id="hotel-list">
  <h2>Our Hotels</h2>

  <form id="searchForm" action="index.php" method="get">
    <input type="search" id="search" name="search" maxlength="100"
      value="<?= e($search) ?>" placeholder="Search by name, city or facility"
      aria-label="Search hotels">
    <button type="submit">Search</button>
  </form>
  <p id="searchStatus" aria-live="polite"><?= count($matches) ?> hotel(s) found</p>

  <?php if (!empty($_SESSION["Viewed"])) { ?>
    <p class="viewed">Recently viewed:
      <?php foreach (array_reverse($_SESSION["Viewed"], true) as $id => $name) { ?>
        <a href="index.php?action=hotel&amp;id=<?= e($id) ?>"><?= e($name) ?></a>
      <?php } ?>
    </p>
  <?php } ?>

  <?php foreach ($hotels as $id => $hotel) { ?>
    <article data-id="<?= e($id) ?>" <?= isset($matches[$id]) ? "" : 'style="display:none"' ?>>
      <img src="<?= e($hotel["image"]) ?>" alt="<?= e($hotel["name"]) ?>" width="300" height="200">
      <h3><?= e($hotel["name"]) ?></h3>
      <p><?= e($hotel["city"]) ?> - <?= e($hotel["description"]) ?></p>
      <ul>
        <?php foreach (explode(",", $hotel["facilities"]) as $facility) { ?>
          <li><?= e(trim($facility)) ?></li>
        <?php } ?>
      </ul>
      <a class="details" href="index.php?action=hotel&amp;id=<?= e($id) ?>">View details</a>
    </article>
  <?php } ?>

  <table id="rooms" border="1">
    <caption>Room types and prices (per night)</caption>
    <thead>
      <tr><th scope="col">Room type</th><th scope="col">Beds</th>
        <th scope="col">Max guests</th><th scope="col">Price (BDT)</th>
        <th scope="col">Facilities</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rooms as $room) { ?>
        <tr><td><?= e($room["name"]) ?></td><td><?= e($room["beds"]) ?></td>
          <td><?= e($room["max"]) ?></td><td><?= number_format($room["price"]) ?></td>
          <td><?= e($room["facilities"]) ?></td></tr>
      <?php } ?>
    </tbody>
  </table>
</section>

<section id="booking">
  <h3>Book Your Stay</h3>
  <?php if (!empty($errors)) { ?>
    <p class="error-message">Please correct the errors below.</p>
  <?php } ?>

  <form id="bookingForm" action="index.php?action=book" method="post"
    onsubmit="return validateForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <p><label for="full_name">Full name *</label><br>
      <input type="text" id="full_name" name="full_name" maxlength="100"
        placeholder="e.g. name" value="<?= value($old, "full_name") ?>">
      <?php errorText($errors, "full_name"); ?></p>
    <p><label for="email">Email *</label><br>
      <input type="email" id="email" name="email" maxlength="190"
        placeholder="name@example.com" value="<?= value($old, "email") ?>" required>
      <?php errorText($errors, "email"); ?></p>
    <p><label for="phone">Phone number *</label><br>
      <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX"
        value="<?= value($old, "phone") ?>" required>
      <?php errorText($errors, "phone"); ?></p>

    <p><label for="hotel">Hotel *</label><br>
      <select id="hotel" name="hotel" required>
        <option value="">-- Select hotel --</option>
        <?php foreach ($hotels as $hotel) { ?>
          <option value="<?= e($hotel["slug"]) ?>"
            <?= ($old["hotel"] ?? "") === $hotel["slug"] ? "selected" : "" ?>><?= e($hotel["name"]) ?></option>
        <?php } ?>
      </select>
      <?php errorText($errors, "hotel"); ?></p>

    <p><label for="room_type">Room type *</label><br>
      <select id="room_type" name="room_type" required>
        <option value="">-- Select room --</option>
        <?php foreach ($rooms as $key => $room) { ?>
          <option value="<?= e($key) ?>" data-name="<?= e($room["name"]) ?>" data-max="<?= e($room["max"]) ?>" <?= ($old["room_type"] ?? "") === $key ? "selected" : "" ?>>
            <?= e($room["name"]) ?> - <?= number_format($room["price"]) ?> BDT</option>
        <?php } ?>
      </select>
      <?php errorText($errors, "room_type"); ?></p>

    <?php foreach (["checkin" => "Check-in date *", "checkout" => "Check-out date *"] as $key => $label) { ?>
      <p><label for="<?= $key ?>"><?= $label ?></label><br>
        <input type="date" id="<?= $key ?>" name="<?= $key ?>"
          min="<?= date("Y-m-d") ?>" value="<?= value($old, $key) ?>">
        <?php errorText($errors, $key); ?></p>
    <?php } ?>

    <?php foreach (["adults" => "Adults *", "children" => "Children"] as $key => $label) { ?>
      <p><label for="<?= $key ?>"><?= $label ?></label><br>
        <input type="number" id="<?= $key ?>" name="<?= $key ?>" value="<?= value($old, $key) ?>">
        <?php errorText($errors, $key); ?></p>
    <?php } ?>

    <?php $payments = ["cash" => "Pay at hotel", "card" => "Credit / debit card",
        "mobile" => "Mobile banking (bKash / Nagad)"]; ?>
    <?php foreach ($payments as $key => $label) { ?>
      <p><input type="radio" id="pay_<?= $key ?>" name="payment" value="<?= $key ?>"
          <?= ($old["payment"] ?? "") === $key ? "checked" : "" ?>>
        <label for="pay_<?= $key ?>"><?= $label ?></label></p>
    <?php } ?>
    <?php errorText($errors, "payment"); ?>

    <p><label for="requests">Special requests</label><br>
      <textarea id="requests" name="requests" rows="4" cols="40" maxlength="300"
        placeholder="Late check-in, extra bed, dietary needs..."><?= value($old, "requests") ?></textarea>
      <?php errorText($errors, "requests"); ?></p>

    <p><input type="checkbox" id="terms" name="terms" value="yes"
        <?= ($old["terms"] ?? "") === "yes" ? "checked" : "" ?> required>
      <label for="terms">I agree to the booking terms and cancellation policy *</label>
      <?php errorText($errors, "terms"); ?></p>

    <p><label><input type="checkbox" class="remember" name="remember" value="yes">
      Remember my name, email and phone for 7 days</label></p>

    <p><button type="submit">Confirm booking</button>
      <button type="reset">Clear form</button></p>
  </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
