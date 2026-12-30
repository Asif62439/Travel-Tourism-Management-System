<section id="my-bookings">
    <h2>My bookings</h2>
    <?php if ($notice !== ""): ?>
        <p class="booking-notice" role="status"><?= e($notice) ?></p>
    <?php endif; ?>
    <p class="muted">Manage bookings made in this browser session.</p>
    <?php if (!$myBookings): ?>
        <p>No bookings yet.</p>
    <?php endif; ?>
    <div class="cards">
        <?php foreach ($myBookings as $item): ?>
            <article class="card">
                <h3><?= e($item["package_title"]) ?></h3>
                <p class="muted">Booking #<?= (int) $item["id"] ?></p>
                <p>Traveler: <?= e($item["traveler"]) ?></p>
                <p>Travel date: <?= e($item["travel_date"]) ?></p>
                <p>Travelers: <?= (int) $item["guests"] ?></p>
                <p>Total: <strong>৳<?= number_format($item["total"]) ?></strong></p>
                <p>Passport: <?= hasStoredPassportImage($item) ? "Attached" : (($item["document_type"] === "passport" && $item["issuing_country"] === "BD") ? "Picture missing" : "Not uploaded") ?></p>
                <div class="booking-actions">
                    <a class="btn primary" href="index.php?action=edit&amp;id=<?= (int) $item["id"] ?>#booking">Edit booking</a>
                    <form method="post" action="index.php?action=receipt" target="tour-receipt-refresh"
                          <?php if (!empty($item["receipt_code"]) && !isShortReceiptCode($item["receipt_code"])): ?>
                          onsubmit="return confirm('Issue a new 12-character verification code? The old code and QR will stop working.');"
                          <?php endif; ?>>
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $item["id"] ?>">
                        <button class="btn secondary" type="submit">Download PDF</button>
                    </form>
                    <form method="post" action="index.php?action=cancel" onsubmit="return confirm('Cancel this booking permanently and remove its document?');">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="booking_id" value="<?= (int) $item["id"] ?>">
                        <button class="btn secondary" type="submit">Cancel booking</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <iframe name="tour-receipt-refresh" title="Download updated booking confirmation" hidden></iframe>
</section>
