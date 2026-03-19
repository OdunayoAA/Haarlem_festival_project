<?php
/**
 * Yummy restaurant cards grid.
 * Expects:
 *   $section — PageSection with title/content
 *   $data['restaurants'] — array of restaurant card data (from PageService::buildRestaurantCards)
 */

$restaurants = $data['restaurants'] ?? [];
?>
<section class="container my-5">
    <?php if (!empty($section->title)): ?>
        <h2 class="fw-bold mb-3"><?= htmlspecialchars($section->title) ?></h2>
    <?php endif; ?>
    <?php if (!empty($section->content)): ?>
        <p class="text-muted mb-4"><?= htmlspecialchars($section->content) ?></p>
    <?php endif; ?>

    <?php if (empty($restaurants)): ?>
        <p class="text-muted">No restaurants available yet.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($restaurants as $r): ?>
                <?php $r = (array)$r; ?>
                <?php include __DIR__ . '/restaurant_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
