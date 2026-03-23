<?php
/**
 * Restaurant card partial.
 * Expects $r as an associative array with keys:
 *   id, title, slug, description, card_image (Image|null), hero_image (Image|null),
 *   sessions (array), min_price (float|null), session_count (int), cuisines (array), location (string)
 */
$cardImg = $r['card_image'] ?? null;
$heroImg = $r['hero_image'] ?? null;
$chosenImg = $cardImg ?: $heroImg;
$rawImg = trim((string) (is_object($chosenImg) ? ($chosenImg->fileName ?? '') : $chosenImg));
$imgSrc = '/assets/yummy/placeholder.png';

if ($rawImg !== '') {
    if (preg_match('#^(?:/|https?://|//|data:)#i', $rawImg)) {
        $imgSrc = $rawImg;
    } else {
        $imgSrc = '/assets/yummy/' . ltrim($rawImg, '/');
    }
}

$imgAlt  = htmlspecialchars($r['title'] ?? '');
$minPrice = $r['min_price'] ?? ($r['regular_range']['min'] ?? null);
$cuisines = $r['cuisines'] ?? [];
$location = $r['location'] ?? '';
$descriptionText = $r['description'] ?? '';
$cuisineAttr = implode(',', array_map('trim', $cuisines));
$priceAttr = $minPrice !== null ? (float)$minPrice : '';
?>
<div class="col-md-6" data-restaurant-card data-cuisines="<?= htmlspecialchars($cuisineAttr) ?>"
      data-price="<?= htmlspecialchars($priceAttr) ?>">
      <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

            <div class="position-relative">
                  <div class="ratio ratio-4x3">
                        <img class="img-fluid object-fit-cover" src="<?= $imgSrc ?>" alt="<?= $imgAlt ?>">
                  </div>

                  <?php if (!empty($minPrice)): ?>
                  <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark fw-bold">
                        From €<?= number_format((float)$minPrice, 2) ?>
                  </span>
                  <?php endif; ?>
            </div>

            <div class="card-body d-flex flex-column">
                  <h5 class="fw-semibold mb-1"><?= htmlspecialchars($r['title'] ?? '') ?></h5>
                  <p class="text-muted small mb-3"><?= htmlspecialchars($descriptionText) ?></p>

                  <?php if ($location): ?>
                  <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                        <i class="fa-solid fa-location-dot text-warning"></i>
                        <span><?= htmlspecialchars($location) ?></span>
                  </div>
                  <?php endif; ?>

                  <div class="d-flex flex-wrap gap-2 mb-2">
                        <?php if (!empty($cuisines)): ?>
                        <?php foreach ($cuisines as $c): ?>
                        <span class="badge bg-warning-subtle text-dark border"><?= htmlspecialchars($c) ?></span>
                        <?php endforeach; ?>
                        <?php endif; ?>
                  </div>

                  <div class="mt-auto d-flex justify-content-end">
                        <a class="btn btn-brand btn-sm" href="/yummy/<?= htmlspecialchars($r['slug'] ?? '') ?>">
                              View details
                        </a>
                  </div>
            </div>

      </div>
</div>
