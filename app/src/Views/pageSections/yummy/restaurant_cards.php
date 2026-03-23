<?php
/**
 * Yummy restaurant cards grid.
 * Expects:
 *   $section — PageSection with title/content
 *   $section->restaurants — array of restaurant card data (from PageService::buildRestaurantCards)
 *   (fallback) $data['restaurants'] if older code paths still pass it
 */

$restaurants = $section->restaurants ?? ($data['restaurants'] ?? []);
$filters     = $section->filters ?? ($data['filters'] ?? []);
?>
<section class="container my-5">
    <div class="row g-4">
        <div class="col-lg-3 order-lg-1">
            <?php include __DIR__ . '/restaurant_filters.php'; ?>
        </div>

        <div class="col-lg-6 order-lg-2">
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
        </div>

        <div class="col-lg-3 order-lg-3">
            <?php
                $restaurantsForMap = $restaurants;
                $restaurants = $restaurantsForMap;
                include __DIR__ . '/restaurant_map.php';
            ?>
        </div>
    </div>
</section>

<script>
(() => {
  const cards = Array.from(document.querySelectorAll('[data-restaurant-card]'));
  const cuisineChecks = Array.from(document.querySelectorAll('.filter-cuisine'));
  const priceButtons = Array.from(document.querySelectorAll('.filter-price'));

  let activePrice = null;

  function applyFilters() {
    const selectedCuisines = cuisineChecks
      .filter(cb => cb.checked)
      .map(cb => cb.value.toLowerCase().trim())
      .filter(Boolean);

    cards.forEach(card => {
      const cardCuisines = (card.dataset.cuisines || '')
        .split(',')
        .map(c => c.toLowerCase().trim())
        .filter(Boolean);
      const cardPrice = parseFloat(card.dataset.price || '0');

      const cuisineOk = selectedCuisines.length === 0 ||
        selectedCuisines.some(c => cardCuisines.includes(c));
      const priceOk = activePrice === null || cardPrice === activePrice;

      card.style.display = (cuisineOk && priceOk) ? '' : 'none';
    });
  }

  cuisineChecks.forEach(cb => cb.addEventListener('change', applyFilters));

  priceButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const val = parseFloat(btn.dataset.price || '0');
      if (activePrice === val) {
        activePrice = null;
        priceButtons.forEach(b => b.classList.remove('active'));
      } else {
        activePrice = val;
        priceButtons.forEach(b => b.classList.toggle('active', b === btn));
      }
      applyFilters();
    });
  });
})();
</script>
