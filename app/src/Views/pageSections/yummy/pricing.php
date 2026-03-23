<?php
// Expects enriched properties from PageService::buildPricing
$prices = $section->prices ?? ($data['prices'] ?? []);
$images = $section->images ?? ($data['images'] ?? []);
$title  = $section->title ?? 'Pricing';
$content = $section->content ?? '';

// De-duplicate prices by ticket type + price + discount to avoid repeated rows.
$dedup = [];
$uniquePrices = [];
foreach ($prices as $p) {
    $type     = $p instanceof \App\Models\TicketPrice ? $p->ticketType : ($p['ticket_type'] ?? '');
    $priceVal = $p instanceof \App\Models\TicketPrice ? $p->price      : ($p['price'] ?? 0);
    $discount = $p instanceof \App\Models\TicketPrice ? $p->discount   : ($p['discount'] ?? 0);
    $key = strtolower(trim($type)) . '|' . (string)$priceVal . '|' . (string)$discount;
    if (isset($dedup[$key])) {
        continue;
    }
    $dedup[$key] = true;
    $uniquePrices[] = $p;
}
$prices = $uniquePrices;
?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-5 pb-4"><?= htmlspecialchars($title); ?></h2>
                <p class="text-muted mb-4"><?= htmlspecialchars($content); ?></p>

                <?php if (empty($prices)): ?>
                    <p class="text-muted">Pricing not available yet.</p>
                <?php else: ?>
                    <div class="list-group shadow-sm">
                        <?php foreach ($prices as $p): ?>
                            <?php
                                $type     = $p instanceof \App\Models\TicketPrice ? $p->ticketType : ($p['ticket_type'] ?? '');
                                $price    = $p instanceof \App\Models\TicketPrice ? $p->price      : ($p['price'] ?? 0);
                                $discount = $p instanceof \App\Models\TicketPrice ? $p->discount   : ($p['discount'] ?? 0);
                            ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($type); ?></div>
                                    <?php if (!empty($discount)): ?>
                                        <div class="text-success small">Discount: <?php echo htmlspecialchars($discount); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="fs-5 fw-bold">€<?php echo number_format((float)$price, 2); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <?php if (!empty($images)): ?>
                    <div class="row g-3">
                        <?php foreach ($images as $idx => $img): ?>
                            <div class="col-6<?php echo $idx === count($images) - 1 && count($images) % 2 !== 0 ? ' col-12' : ''; ?>">
                                <?php
                                    $file = $img instanceof \App\Models\Image ? $img->fileName : ($img['file_name'] ?? '');
                                    $type = $img instanceof \App\Models\Image ? $img->imageType : ($img['image_type'] ?? '');
                                ?>
                                <img class="img-fluid rounded-4 shadow-sm yummy-pricing-image" src="/assets/yummy/<?php echo htmlspecialchars($file); ?>" alt="<?php echo htmlspecialchars($type); ?>">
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
