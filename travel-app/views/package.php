<article class="card" id="<?= e($slug) ?>" <?= isset($matches[$slug]) ? "" : "hidden" ?>>
    <figure>
        <img src="assets/images/<?= e($package["image"]) ?>"
             alt="<?= e($package["image_alt"]) ?>" width="320">
    </figure>
    <h3><?= e($package["name"]) ?></h3>
    <p class="muted"><?= e($package["duration"]) ?></p>
    <p><strong>৳<?= number_format($package["price"]) ?></strong> per person</p>
    <div class="package-details">
        <h4><?= e($package["title"]) ?></h4>
        <p><strong>Included</strong> — <?= e($package["included"]) ?></p>
        <h4>Itinerary</h4>
        <ol>
            <?php foreach (explode("\n", $package["itinerary"]) as $item): ?>
                <li><?= e($item) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
    <p>
        <a class="btn primary book-now" data-package="<?= e($slug) ?>"
           href="index.php?package=<?= rawurlencode($slug) ?>#booking">Book now</a>
    </p>
</article>
