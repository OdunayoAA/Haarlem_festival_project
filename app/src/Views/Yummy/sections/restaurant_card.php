<?php
/** @var \App\Models\Yummy\YummyRestaurant $r */

?>
<div class="col-md-6">
    <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="position-relative">
            <div class="ratio ratio-4x3">
                <?php $cardImg = $r->cardImage ?? ''; ?>
                <img class="img-fluid object-fit-cover" src="/assets/yummy/<?= htmlspecialchars($cardImg); ?>" alt="<?= htmlspecialchars($r->title); ?>">
            </div>
        </div>
        <div class="card-body d-flex flex-column">
            <h5 class="fw-semibold mb-1"><?= htmlspecialchars($r->title); ?></h5>
            <p class="text-muted small mb-3"><?= htmlspecialchars($r->description ?? ''); ?></p>
            <div class="mt-auto d-flex justify-content-end">
                <a class="btn btn-brand btn-sm" href="/yummy/<?= htmlspecialchars($r->slug); ?>">View details</a>
            </div>
        </div>
    </div>
</div>
