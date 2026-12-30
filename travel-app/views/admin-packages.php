<?php require __DIR__ . "/admin-header.php"; ?>
<main class="wrap admin-page">
    <div class="admin-heading">
        <h1>Manage tour packages</h1>
        <?php if (!$editor): ?><a class="btn primary" href="admin.php?action=add#editor">Add new package</a><?php endif; ?>
    </div>
    <?php if ($notice !== ""): ?><p class="booking-notice" role="status"><?= e($notice) ?></p><?php endif; ?>

    <?php if ($editor): ?>
    <section id="editor">
        <h2><?= $editing ? "Edit package" : "Add new package" ?></h2>
        <form class="panel" method="post" action="admin.php?action=save" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= $editing ? (int) $editing["id"] : "" ?>">
            <?php if ($error !== ""): ?><p class="field-error" role="alert"><?= e($error) ?></p><?php endif; ?>
            <p><label for="name">Destination name</label><input id="name" name="name" maxlength="100" value="<?= e($old["name"] ?? "") ?>" required></p>
            <p><label for="region">Region</label>
               <select id="region" name="region" required>
                   <option value="bangladesh" <?= ($old["region"] ?? "") === "bangladesh" ? "selected" : "" ?>>Bangladesh</option>
                   <option value="international" <?= ($old["region"] ?? "") === "international" ? "selected" : "" ?>>International</option>
               </select>
            </p>
            <p><label for="title">Package title</label><input id="title" name="title" maxlength="150" value="<?= e($old["title"] ?? "") ?>" required></p>
            <p><label for="duration">Duration</label><input id="duration" name="duration" maxlength="80" value="<?= e($old["duration"] ?? "") ?>" placeholder="3 days · 2 nights" required></p>
            <p><label for="price">Price per person (BDT)</label><input id="price" name="price" type="number" min="1" max="10000000" step="1" value="<?= e($old["price"] ?? "") ?>" required></p>
            <p><label for="included">Included services</label><input id="included" name="included" maxlength="255" value="<?= e($old["included"] ?? "") ?>" required></p>
            <p><label for="itinerary">Itinerary (one item per line)</label><textarea id="itinerary" name="itinerary" rows="5" maxlength="5000" required><?= e($old["itinerary"] ?? "") ?></textarea></p>
            <p><label for="image_alt">Photo description (optional)</label><input id="image_alt" name="image_alt" maxlength="150" value="<?= e($old["image_alt"] ?? "") ?>"></p>
            <?php if ($editing): ?><img class="admin-preview" src="assets/images/<?= e($editing["image"]) ?>" alt="<?= e($editing["image_alt"]) ?>"><?php endif; ?>
            <p><label for="image">Package photo<?= $editing ? " (optional replacement)" : "" ?></label>
               <input type="file" name="image" id="image" accept="image/jpeg,image/png" <?= $editing ? "" : "required" ?>>
               <small>JPG or PNG, up to 2 MB. <?= $editing ? "Leave empty to keep the current photo." : "" ?></small>
            </p>
            <button class="btn primary" type="submit">Save package</button>
            <a class="btn secondary" href="admin.php">Cancel</a>
        </form>
    </section>
    <?php endif; ?>

    <h2>All packages</h2>
    <?php if (!$packages): ?><p>No packages yet.</p><?php endif; ?>
    <div class="cards">
        <?php foreach ($packages as $package): ?>
        <article class="card">
            <figure><img src="assets/images/<?= e($package["image"]) ?>" alt="<?= e($package["image_alt"]) ?>" width="320"></figure>
            <h3><?= e($package["name"]) ?></h3>
            <p class="muted"><?= e($package["title"]) ?> · <?= e(ucfirst($package["region"])) ?></p>
            <p><strong>৳<?= number_format($package["price"]) ?></strong> per person</p>
            <p class="<?= $package["active"] ? "booking-notice" : "muted" ?>"><?= $package["active"] ? "Active" : "Archived" ?></p>
            <div class="booking-actions">
                <a class="btn primary" href="admin.php?action=edit&amp;id=<?= (int) $package["id"] ?>#editor">Edit</a>
                <form method="post" action="admin.php?action=status"
                    <?= $package["active"] ? 'onsubmit="return confirm(\'Remove this package from the public list? Existing bookings are retained.\');"' : "" ?>>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $package["id"] ?>">
                    <input type="hidden" name="active" value="<?= $package["active"] ? "0" : "1" ?>">
                    <button type="submit" class="btn secondary"><?= $package["active"] ? "Delete" : "Restore" ?></button>
                </form>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
