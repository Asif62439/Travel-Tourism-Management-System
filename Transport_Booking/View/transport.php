
<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/User.php";

$errors = $errors ?? [];

if (!isset($booking)) {
    $user = getUser($_SESSION["UserId"]);

    $booking = [
        "transportType" => "",
        "transportClass" => "",
        "from" => "",
        "to" => "",
        "travelDate" => "",
        "passengers" => "",
        "fullName" => $user["name"] ?? "",
        "email" => $user["email"] ?? "",
        "phone" => $user["phone"] ?? "",
        "nationality" => "",
        "nid" => "",
        "payment" => "",
        "comment" => "",
        "terms" => ""
    ];
}

$cities = ["Dhaka", "Chattogram", "Sylhet", "Rajshahi", "Khulna", "Cox's Bazar"];

require __DIR__ . "/header.php";
?>

<h2 id="transport">Transport Booking</h2>

<p class="error"><?= e($errors["Form"] ?? "") ?></p>

<form action="../Controller/validate.php" method="post"
    id="transportForm" enctype="multipart/form-data"
    onsubmit="return validateTransportForm()" novalidate>

    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <fieldset>
        <legend>Booking Information</legend>

        <div>
            <label for="transportType">Transport Type:</label>
            <select id="transportType" name="transportType">
                <option value="">Select Transport</option>
                <option value="bus" <?php if (($booking["transportType"] ?? "") === "bus") echo "selected"; ?>>Bus</option>
                <option value="train" <?php if (($booking["transportType"] ?? "") === "train") echo "selected"; ?>>Train</option>
                <option value="flight" <?php if (($booking["transportType"] ?? "") === "flight") echo "selected"; ?>>Flight</option>
            </select>
            <span id="typeError" class="error"><?= e($errors["transportType"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="transportClass">Class:</label>
            <select id="transportClass" name="transportClass">
                <option value="">Select Class</option>
                <?php foreach (["Economy", "Business", "AC", "Non-AC", "Sleeping Coach"] as $class) { ?>
                    <option value="<?= e($class) ?>"
                        <?php if (($booking["transportClass"] ?? "") === $class) echo "selected"; ?>>
                        <?= e($class) ?>
                    </option>
                <?php } ?>
            </select>
            <span id="classError" class="error"><?= e($errors["transportClass"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="from">From:</label>
            <select id="from" name="from">
                <option value="">Select Departure</option>
                <?php foreach ($cities as $city) { ?>
                    <option value="<?= e($city) ?>"
                        <?php if (($booking["from"] ?? "") === $city) echo "selected"; ?>>
                        <?= e($city) ?>
                    </option>
                <?php } ?>
            </select>
            <span id="fromError" class="error"><?= e($errors["from"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="to">To:</label>
            <select id="to" name="to">
                <option value="">Select Destination</option>
                <?php foreach ($cities as $city) { ?>
                    <option value="<?= e($city) ?>"
                        <?php if (($booking["to"] ?? "") === $city) echo "selected"; ?>>
                        <?= e($city) ?>
                    </option>
                <?php } ?>
            </select>
            <span id="toError" class="error"><?= e($errors["to"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="travelDate">Travel Date:</label>
            <input type="date" id="travelDate" name="travelDate"
                value="<?= e($booking["travelDate"] ?? "") ?>">
            <span id="dateError" class="error"><?= e($errors["travelDate"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="passengers">Number of Passengers:</label>
            <input type="number" id="passengers" name="passengers"
                min="1" max="5" value="<?= e($booking["passengers"] ?? "") ?>">
            <span id="pNumError" class="error"><?= e($errors["passengers"] ?? "") ?></span>
        </div>
        <br>
    </fieldset>

    <fieldset>
        <legend>Passenger Information</legend>

        <div>
            <label for="fullName">Full Name:</label>
            <input type="text" id="fullName" name="fullName"
                value="<?= e($booking["fullName"] ?? "") ?>">
            <span id="nameError" class="error"><?= e($errors["fullName"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                value="<?= e($booking["email"] ?? "") ?>">
            <span id="emailError" class="error"><?= e($errors["email"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone"
                value="<?= e($booking["phone"] ?? "") ?>">
            <span id="phoneError" class="error"><?= e($errors["phone"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="nationality">Nationality:</label>
            <select id="nationality" name="nationality">
                <option value="">Select Nationality</option>
                <option value="Bangladeshi" <?php if (($booking["nationality"] ?? "") === "Bangladeshi") echo "selected"; ?>>Bangladeshi</option>
                <option value="Other" <?php if (($booking["nationality"] ?? "") === "Other") echo "selected"; ?>>Other</option>
            </select>
            <span id="nationError" class="error"><?= e($errors["nationality"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="nid">NID/Passport Number:</label>
            <input type="text" id="nid" name="nid"
                value="<?= e($booking["nid"] ?? "") ?>">
            <span id="nidError" class="error"><?= e($errors["nid"] ?? "") ?></span>
        </div>
        <br>

        
<div>
    <label>Payment Method:</label>

    <div class="payment-options">
        <?php foreach (["bKash", "Nagad", "Card", "Cash"] as $method) { ?>
            <label>
                <input type="radio" name="payment"
                    value="<?= e($method) ?>"
                    <?php if (($booking["payment"] ?? "") === $method) echo "checked"; ?>>
                <?= e($method) ?>
            </label>
        <?php } ?>
    </div>

    <span class="error" id="payError"><?= e($errors["payment"] ?? "") ?></span>
</div>
<br>

        <br>

        <div>
            <label for="comment">Comment:(Optional)</label>
            <textarea id="comment" name="comment" maxlength="300"><?= e($booking["comment"] ?? "") ?></textarea>
            <span class="error"><?= e($errors["comment"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label for="photo">Photo (optional, JPG/PNG, max 2 MB):</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
            <span class="error"><?= e($errors["photo"] ?? "") ?></span>
        </div>
        <br>

        <div>
            <label>
                <input type="checkbox" id="terms" name="terms" value="on"
                    <?php if (($booking["terms"] ?? "") === "on") echo "checked"; ?>>
                I accept the Terms and Conditions
            </label>
            <span id="termError" class="error"><?= e($errors["terms"] ?? "") ?></span>
        </div>
        <br>

        <p id="bookingMessage" class="error"></p>

        <button type="reset">Reset</button>
        <button type="submit">Book Now</button>
    </fieldset>
</form>

<?php require __DIR__ . "/footer.php"; ?>
