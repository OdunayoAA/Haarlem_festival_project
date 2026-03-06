<?php
// Expects $data['prices'] (ticket_type, price, discount) and $data['images']
$prices = $data['prices'] ?? [];
$images = $data['images'] ?? [];
?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Pricing</h2>
                <p class="text-muted mb-4">Choose the right menu option for your visit.</p>

                <?php if (empty($prices)): ?>
                    <p class="text-muted">Pricing not available yet.</p>
                <?php else: ?>
                    <div class="list-group shadow-sm">
                        <?php foreach ($prices as $p): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($p['ticket_type']); ?></div>
                                    <?php if (!empty($p['discount'])): ?>
                                        <div class="text-success small">Discount: <?php echo htmlspecialchars($p['discount']); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="fs-5 fw-bold">€<?php echo number_format((float)$p['price'], 2); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <?php if (!empty($images)): ?>
                    <div class="row g-3">
                        <?php foreach ($images as $img): ?>
                            <div class="col-6">
                                <img class="img-fluid rounded-4 shadow-sm" src="/assets/yummy/<?php echo htmlspecialchars($img['file_name']); ?>" alt="<?php echo htmlspecialchars($img['image_type']); ?>">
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
