<?php
/** @var \App\Models\Database\Content\PageSection $section */
/** @var \App\Models\Database\Commerce\TicketPrice[] $prices */
/** @var \App\Models\Database\Content\Image[] $images */

$prices = $section->prices ?? [];
$images = $section->images ?? [];
$title = $section->title ?? 'Pricing';
$content = $section->content ?? '';

$dedup = [];
$uniquePrices = [];
foreach ($prices as $priceRow) {
    $type = $priceRow->ticketType;
    $priceValue = $priceRow->price;
    $discount = $priceRow->discount;
    $key = strtolower(trim((string) $type)) . '|' . (string) $priceValue . '|' . (string) $discount;

    if (isset($dedup[$key])) {
        continue;
    }

    $dedup[$key] = true;
    $uniquePrices[] = $priceRow;
}

$prices = $uniquePrices;
?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-5 pb-4"><?= htmlspecialchars($title) ?></h2>
                <p class="text-muted mb-4"><?= htmlspecialchars($content) ?></p>

                <?php if ($prices === []): ?>
                <p class="text-muted">Pricing not available yet.</p>
                <?php else: ?>
                <div class="list-group shadow-sm">
                    <?php foreach ($prices as $priceRow): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars($priceRow->ticketType) ?></div>
                            <?php if (!empty($priceRow->discount)): ?>
                            <div class="text-success small">Discount: <?= htmlspecialchars((string) $priceRow->discount) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="fs-5 fw-bold">&euro;<?= number_format((float) $priceRow->price, 2) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <?php if ($images !== []): ?>
                <div class="row g-3">
                    <?php foreach ($images as $index => $image): ?>
                    <?php
                    $columnClass = $index === count($images) - 1 && count($images) % 2 !== 0 ? ' col-12' : '';
                    ?>
                    <div class="col-6<?= $columnClass ?>">
                        <img class="img-fluid rounded-4 shadow-sm yummy-pricing-image" src="<?= htmlspecialchars($image->fileName) ?>" alt="<?= htmlspecialchars($image->imageType) ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
