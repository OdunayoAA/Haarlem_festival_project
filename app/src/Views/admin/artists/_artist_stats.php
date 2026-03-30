<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Career Stats</h2>
            <p class="text-muted mb-0">These values feed the public dance artist career highlight counters.</p>
        </div>

        <div class="row g-3">
            <?php foreach ($viewModel->stats as $statIndex => $stat): ?>
            <div class="col-12 col-lg-4">
                <div class="border rounded p-3 h-100">
                    <h3 class="h6 mb-3">Stat <?= $statIndex + 1 ?></h3>
                    <input type="hidden" name="stats[<?= $statIndex ?>][id]" value="<?= (int) $stat->id ?>">

                    <div class="mb-3">
                        <label class="form-label" for="stat_<?= $statIndex ?>_key">Technical Key</label>
                        <input id="stat_<?= $statIndex ?>_key" type="text" name="stats[<?= $statIndex ?>][stat_key]" value="<?= htmlspecialchars($stat->statKey) ?>" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="stat_<?= $statIndex ?>_value">Value</label>
                        <input id="stat_<?= $statIndex ?>_value" type="text" name="stats[<?= $statIndex ?>][stat_value]" value="<?= htmlspecialchars($stat->statValue) ?>" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="stat_<?= $statIndex ?>_label">Label</label>
                        <input id="stat_<?= $statIndex ?>_label" type="text" name="stats[<?= $statIndex ?>][stat_label]" value="<?= htmlspecialchars($stat->statLabel) ?>" class="form-control">
                    </div>

                    <div>
                        <label class="form-label" for="stat_<?= $statIndex ?>_sort_order">Sort Order</label>
                        <input id="stat_<?= $statIndex ?>_sort_order" type="number" min="1" name="stats[<?= $statIndex ?>][sort_order]" value="<?= (int) $stat->sortOrder ?>" class="form-control">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
