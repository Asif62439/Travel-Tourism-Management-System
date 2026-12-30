<?php require __DIR__ . "/header.php"; ?>
<main class="wrap verification-page">
    <h1>Verify booking</h1>
    <form action="index.php?action=verify" method="post" class="panel">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <p>
            <label for="receipt-code">Verification code</label>
            <input id="receipt-code" name="receipt_code" type="text"
                   value="<?= e($input) ?>" maxlength="50" autocomplete="off"
                   spellcheck="false" autocapitalize="characters" placeholder="Enter the code printed on your PDF" required>
            <small>Enter the printed code (hyphens optional), or scan the QR code.</small>
        </p>
        <button class="btn primary" type="submit">Verify</button>
    </form>

    <?php if ($error !== ""): ?>
        <p class="field-error" role="status"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if ($verified): ?>
        <section class="panel verification-result" aria-labelledby="verified-title">
            <h2 id="verified-title" class="booking-notice">Current booking found</h2>
            <p>Compare every detail below with the PDF. A valid code alone does not prove that a downloaded file is unchanged.</p>
            <dl class="verification-details">
                <dt>Booking ID</dt><dd>#<?= (int) $verified["id"] ?></dd>
                <dt>Traveler</dt><dd><?= e($verified["traveler"]) ?></dd>
                <dt>Package</dt><dd><?= e($verified["package_title"]) ?></dd>
                <dt>Travel date</dt><dd><?= e($verified["travel_date"]) ?></dd>
                <dt>Number of travelers</dt><dd><?= (int) $verified["guests"] ?></dd>
                <dt>Selected payment method</dt><dd><?= e($methods[$verified["payment"]] ?? $verified["payment"]) ?></dd>
                <dt>Booking total</dt><dd><strong>BDT <?= number_format($verified["total"]) ?></strong></dd>
                <dt>Payment status</dt><dd><?= e($paymentStatus) ?></dd>
            </dl>
            <p class="muted">No real payment has been processed.</p>
        </section>
    <?php endif; ?>
</main>
<script src="assets/verify-qr.js?v=22"></script>
<?php require __DIR__ . "/footer.php"; ?>
