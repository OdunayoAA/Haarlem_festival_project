<?php
$restaurants = $section->restaurants ?? [];
$filters     = $section->filters ?? null;
?>
<section class="container my-5">

    <?php if (!empty($section->title)): ?>
    <h2 class="fw-bold mb-1"><?= htmlspecialchars($section->title) ?></h2>
    <?php endif; ?>
    <?php if (!empty($section->content)): ?>
    <p class="text-muted mb-4"><?= htmlspecialchars($section->content) ?></p>
    <?php endif; ?>

    <!-- Mobile: filter toggle -->
    <button class="btn btn-outline-warning btn-sm d-lg-none mb-3"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#filtersCollapse">
        <i class="fa-solid fa-sliders me-1"></i> Filters
    </button>

    <div class="row g-4">

        <!-- Filters -->
        <div class="col-lg-3 order-lg-1">
            <div class="collapse d-lg-block" id="filtersCollapse">
                <?php include __DIR__ . '/restaurant_filters.php'; ?>
            </div>
        </div>

        <!-- Cards -->
        <div class="col-lg-6 order-lg-2">
            <?php if (empty($restaurants)): ?>
            <p class="text-muted">No restaurants available yet.</p>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($restaurants as $r): ?>
                    <?php include __DIR__ . '/restaurant_card.php'; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Map -->
        <div class="col-lg-3 order-lg-3">
            <?php include __DIR__ . '/restaurant_map.php'; ?>
        </div>

    </div>
</section>

<script>
(() => {
    const cards         = Array.from(document.querySelectorAll('[data-restaurant-card]'));
    const cuisineChecks = Array.from(document.querySelectorAll('.filter-cuisine'));
    const priceButtons  = Array.from(document.querySelectorAll('.filter-price'));
    let activePrice     = null;

    function applyFilters() {
        const selected = cuisineChecks
            .filter(cb => cb.checked)
            .map(cb => cb.value.toLowerCase().trim());

        cards.forEach(card => {
            const cardCuisines = (card.dataset.cuisines || '').split(',').map(c => c.toLowerCase().trim()).filter(Boolean);
            const cardPrice    = parseFloat(card.dataset.price || '0');
            const cuisineOk    = selected.length === 0 || selected.some(c => cardCuisines.includes(c));
            const priceOk      = activePrice === null || cardPrice === activePrice;
            card.style.display = (cuisineOk && priceOk) ? '' : 'none';
        });
    }

    cuisineChecks.forEach(cb => cb.addEventListener('change', applyFilters));

    priceButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = parseFloat(btn.dataset.price || '0');
            activePrice = activePrice === val ? null : val;
            priceButtons.forEach(b => b.classList.toggle('active', b === btn && activePrice !== null));
            applyFilters();
        });
    });
})();
</script>
