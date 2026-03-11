<?php
// Sidebar filters for Yummy restaurants
?>
<div class="filter-card p-4 shadow-sm bg-white">
    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders me-2"></i> Filters</h5>

    <div class="mb-4">
        <h6 class="fw-bold mb-3">Cuisine Type</h6>
        <?php foreach (($filters->cuisines ?? []) as $cuisine): ?>
            <?php $id = strtolower(str_replace([' ', '&'], ['_', 'and'], $cuisine)); ?>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="<?= htmlspecialchars($id) ?>">
                <label class="form-check-label small" for="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($cuisine) ?></label>
            </div>
        <?php endforeach; ?>
        <?php if (empty($filters->cuisines ?? [])): ?>
            <p class="text-muted small mb-0">No cuisines available.</p>
        <?php endif; ?>
    </div>


    <div>
        <h6 class="fw-bold mb-3">Price Range</h6>
        <?php if (!empty($filters->prices ?? [])): ?>
            <?php foreach ($filters->prices as $price): ?>
                <button class="btn btn-outline-warning btn-sm fw-bold">€<?= number_format((float)$price, 0) ?></button>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted small mb-0">No prices available.</p>
        <?php endif; ?>
    </div>
</div>
