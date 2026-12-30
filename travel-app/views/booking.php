<section id="booking" <?= $showForm ? "" : "hidden" ?>>
    <h2><?= $editing ? "Edit booking #" . (int) $editing["id"] : "Booking registration" ?></h2>
    <form class="panel" action="index.php?action=<?= $editing ? "update" : "book" ?>#booking" method="post"
          enctype="multipart/form-data" data-editing="<?= $editing ? "yes" : "no" ?>"
          data-remember="<?= $remembered ? "yes" : "no" ?>" aria-describedby="booking-note" onsubmit="return validateForm()" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="booking_token" value="<?= e($formToken) ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="booking_id" value="<?= (int) $editing["id"] ?>">
        <?php endif; ?>
        <fieldset>
            <legend>Traveler info</legend>
            <p>
                <label for="traveler">Full name</label>
                <input type="text" id="traveler" name="traveler" autocomplete="name"
                       value="<?= value($old, "traveler") ?>" maxlength="100" required>
                <?php errorText($errors, "traveler"); ?>
            </p>
            <p>
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" autocomplete="tel"
                       value="<?= value($old, "phone") ?>" maxlength="15" required>
                <?php errorText($errors, "phone"); ?>
            </p>
            <p>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email"
                       value="<?= value($old, "email") ?>" maxlength="190" required>
                <?php errorText($errors, "email"); ?>
            </p>
            <p>
                <label for="request">Special request (optional)</label>
                <textarea id="request" name="request" maxlength="1200" rows="3"><?= value($old, "request") ?></textarea>
                <?php errorText($errors, "request"); ?>
            </p>
        </fieldset>
        <fieldset>
            <legend>Bangladesh Passport details (optional)</legend>
            <?php
                $hasBangladeshPassport = ($editing["document_type"] ?? "") === "passport" &&
                    ($editing["issuing_country"] ?? "") === "BD";
                $hasPicture = hasStoredPassportImage($editing);
                $passportRule = passportRule();
            ?>
            <p>
                <label for="document_type">Passport document</label>
                <select id="document_type" name="document_type"
                        data-current="<?= $hasPicture ? "passport" : "" ?>">
                    <?php foreach (["" => "None", "passport" => "Bangladesh Passport"] as $type => $name): ?>
                        <option value="<?= e($type) ?>" <?= ($old["document_type"] ?? "") === $type ? "selected" : "" ?>><?= e($name) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php errorText($errors, "document_type"); ?>
            </p>
            <?php if (!empty($editing["document_type"]) && !$hasBangladeshPassport): ?>
                <small>An older attachment is no longer supported. Save with None to remove it, or upload a Bangladesh passport to replace it.</small>
            <?php elseif ($hasBangladeshPassport && !$hasPicture): ?>
                <small>The saved passport picture is missing. Upload a replacement or choose None.</small>
            <?php elseif ($hasPicture): ?>
                <small>A Bangladesh passport is attached. Choose a new picture to replace it, or choose None to remove it.</small>
            <?php endif; ?>
            <p id="document-number-row">
                <label for="document_number" id="document-number-label">Passport Number</label>
                <input type="text" id="document_number" name="document_number"
                       value="<?= value($old, "document_number") ?>" maxlength="9"
                       data-pattern="<?= e($passportRule["pattern"]) ?>"
                       data-hint="<?= e($passportRule["hint"]) ?>"
                       autocomplete="off" placeholder="Enter passport number">
                <?php errorText($errors, "document_number"); ?>
                <small><?= e($passportRule["hint"]) ?></small>
                <small>Use a fictional passport number for the class demo.</small>
            </p>
            <p id="document-image-row">
                <label for="document_image">Upload passport picture</label>
                <input type="file" name="document_image" id="document_image" accept="image/jpeg,image/png">
                <?php errorText($errors, "document_image"); ?>
                <?php if ($errors && ($old["document_type"] ?? "") === "passport"): ?>
                    <small>If you selected a picture before submitting, choose it again before retrying.</small>
                <?php endif; ?>
                <small>JPG or PNG, max 2 MB. For this class demo, use a sample or redacted image, not a real passport.</small>
            </p>
        </fieldset>
        <fieldset>
            <legend>Package &amp; date</legend>
            <p>
                <label for="package">Package</label>
                <select id="package" name="package" required>
                    <option value="" disabled <?= !isset($bookingPackages[$old["package"] ?? ""]) ? "selected" : "" ?>>Select a package</option>
                    <?php foreach ($bookingPackages as $slug => $package): ?>
                        <option value="<?= e($slug) ?>" data-price="<?= (int) $package["price"] ?>"
                            <?= ($old["package"] ?? "") === $slug ? "selected" : "" ?>>
                            <?= e($package["title"]) ?><?= empty($package["active"]) ? " (archived)" : "" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php errorText($errors, "package"); ?>
            </p>
            <p>
                <label for="date">Travel date</label>
                <input type="date" id="date" name="date" min="<?= date("Y-m-d") ?>" max="9999-12-31"
                       value="<?= value($old, "date") ?>" required>
                <?php errorText($errors, "date"); ?>
            </p>
            <p>
                <label for="guests">Travelers</label>
                <input type="number" id="guests" name="guests" min="1" max="20"
                       value="<?= value($old, "guests") ?>" required>
                <?php errorText($errors, "guests"); ?>
            </p>
            <p id="estimated-total" aria-live="polite"></p>
        </fieldset>
        <fieldset>
            <legend>Payment method</legend>
            <?php foreach ($methods as $key => $label): ?>
                <label>
                    <input type="radio" name="payment" value="<?= e($key) ?>"
                         <?= ($old["payment"] ?? "") === $key ? "checked" : "" ?> required>
                    <?= e($label) ?>
                </label>
            <?php endforeach; ?>
            <?php errorText($errors, "payment"); ?>
        </fieldset>
        <label>
            <input type="checkbox" id="remember" name="remember" value="yes"
                <?= ($old["remember"] ?? "") === "yes" ? "checked" : "" ?>>
            Remember my package choice
        </label>
        <p id="booking-note" role="status" <?= $errors ? 'class="field-error"' : "" ?>>
            <?= $errors ? "Please correct the highlighted fields." : ($editing ? "Edit the details, then save." : "Fill in the form to submit your demo booking.") ?>
        </p>
        <button class="btn primary" type="submit"><?= $editing ? "Save changes" : "Submit booking" ?></button>
        <?php if ($editing): ?>
            <a class="btn secondary" href="index.php#my-bookings">Discard changes</a>
        <?php endif; ?>
    </form>
</section>
