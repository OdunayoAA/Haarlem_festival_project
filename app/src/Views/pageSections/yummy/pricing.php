<?php
// Expects enriched properties from PageService::buildPricing
$prices = $section->prices ?? [];
$images = $section->images ?? [];
$title = $section->title ?? 'Pricing';
$content = $section->content ?? '';

$dedup = [];
$uniquePrices = [];
foreach ($prices as $priceRow) {
    $type = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->ticketType : ($priceRow['ticket_type'] ?? '');
    $priceValue = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->price : ($priceRow['price'] ?? 0);
    $discount = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->discount : ($priceRow['discount'] ?? 0);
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
                    <?php
                    $type = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->ticketType : ($priceRow['ticket_type'] ?? '');
                    $priceValue = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->price : ($priceRow['price'] ?? 0);
                    $discount = $priceRow instanceof \App\Models\TicketPrice ? $priceRow->discount : ($priceRow['discount'] ?? 0);
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars((string) $type) ?></div>
                            <?php if (!empty($discount)): ?>
                            <div class="text-success small">Discount: <?= htmlspecialchars((string) $discount) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="fs-5 fw-bold">&euro;<?= number_format((float) $priceValue, 2) ?></div>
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
                    $file = is_object($image) ? ($image->fileName ?? '') : ($image['file_name'] ?? '');
                    $type = is_object($image) ? ($image->imageType ?? '') : ($image['image_type'] ?? '');
                    $columnClass = $index === count($images) - 1 && count($images) % 2 !== 0 ? ' col-12' : '';
                    ?>
                    <div class="col-6<?= $columnClass ?>">
                        <img class="img-fluid rounded-4 shadow-sm yummy-pricing-image" src="<?= htmlspecialchars((string) $file) ?>" alt="<?= htmlspecialchars((string) $type) ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <img class="img-fluid rounded-4 shadow-sm" src="/assets/yummy/home_hero_main.png" alt="Yummy pricing">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
