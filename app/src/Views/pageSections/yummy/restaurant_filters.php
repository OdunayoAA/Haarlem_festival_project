<?php
// Sidebar filters for Yummy restaurants
$cuisines = $filters['cuisines'] ?? [];
$prices   = $filters['prices']   ?? [];
?>
<div class="filter-card p-4 shadow-sm bg-white">
    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders me-2"></i> Filters</h5>

    <div class="mb-4">
        <h6 class="fw-bold mb-3">Cuisine Type</h6>
        <?php foreach ($cuisines as $cuisine): ?>
            <?php $id = strtolower(str_replace([' ', '&'], ['_', 'and'], $cuisine)); ?>
            <div class="form-check mb-2">
                <input class="form-check-input filter-cuisine" type="checkbox" id="<?= htmlspecialchars($id) ?>" value="<?= htmlspecialchars($cuisine) ?>">
                <label class="form-check-label small" for="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($cuisine) ?></label>
            </div>
        <?php endforeach; ?>
        <?php if (empty($cuisines)): ?>
            <p class="text-muted small mb-0">No cuisines available.</p>
        <?php endif; ?>
    </div>


    <div>
        <h6 class="fw-bold mb-3">Price Range</h6>
        <?php if (!empty($prices)): ?>
            <?php foreach ($prices as $price): ?>
                <?php
                    $label = '€' . number_format((float)$price, 2);
                    $val   = (float)$price;
                ?>
                <button type="button"
                        class="btn btn-outline-warning btn-sm fw-bold me-2 mb-2 filter-price"
                        data-price="<?= htmlspecialchars($val) ?>">
                    <?= htmlspecialchars($label) ?>
                </button>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted small mb-0">No prices available.</p>
        <?php endif; ?>
    </div>
</div>
