<?php
require __DIR__ . "/header.php";

function value($old, $key) {
    return e($old[$key] ?? "");
}

function errorText($errors, $key) {
    if (isset($errors[$key])) {
        echo '<small class="field-error">' . e($errors[$key]) . '</small>';
    }
}
?>
<main class="wrap">
    <section class="hero">
        <div>
            <h1>Find your next <strong>escape.</strong></h1>
            <p>Explore Bangladesh and international tour packages.</p>
            <a class="btn primary" href="<?= $showForm ? "index.php#packages" : "#packages" ?>">Explore packages</a>
        </div>
        <figure>
            <img src="assets/images/hero.jpeg" alt="Cox’s Bazar beach" width="320">
        </figure>
    </section>

    <nav id="packages" aria-label="Package regions">
        <a href="<?= $showForm ? "index.php#bangladesh" : "#bangladesh" ?>">Bangladesh</a>
        <a href="<?= $showForm ? "index.php#international" : "#international" ?>">International</a>
    </nav>

    <form action="index.php#packages" method="get" class="package-search">
        <label for="search">Search tour packages</label>
        <div>
            <input type="search" id="search" name="search" maxlength="100"
                   placeholder="Start typing a destination name" value="<?= e($search) ?>">
            <button class="btn primary" type="submit">Search</button>
        </div>
    </form>
    <p id="search-note" role="status" <?= $matches && !$searchError ? "hidden" : "" ?>><?= $searchError ? "Search must be valid text up to 100 characters." : "No matching packages found." ?></p>

    <?php foreach (["bangladesh" => "Bangladesh packages", "international" => "International packages"] as $region => $heading): ?>
        <?php
            $regionMatches = false;
            foreach ($matches as $match) {
                if ($match["region"] === $region) { $regionMatches = true; break; }
            }
        ?>
        <section id="<?= e($region) ?>" <?= $regionMatches ? "" : "hidden" ?>>
            <h2><?= e($heading) ?></h2>
            <div class="cards">
                <?php foreach ($packages as $slug => $package): ?>
                    <?php if ($package["region"] === $region): ?>
                        <?php require __DIR__ . "/package.php"; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <?php require __DIR__ . "/booking.php"; ?>
    <?php if ($booking): ?>
        <?php require __DIR__ . "/receipt.php"; ?>
    <?php endif; ?>
    <?php require __DIR__ . "/my-bookings.php"; ?>
</main>
<?php require __DIR__ . "/footer.php"; ?>
