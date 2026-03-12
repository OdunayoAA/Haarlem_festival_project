<?php
// Displays all how_it_works steps in one row with heading
/** @var \App\Models\PageSection[] $steps */
?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">How It <span style="color: var(--brand-orange); text-decoration: underline wavy;">Works?</span></h2>
        </div>
        <div class="d-flex gap-3 flex-wrap justify-content-center">
            <?php foreach ($steps as $section): ?>
                <div class="text-center" style="min-width:200px; max-width:240px;">
                    <div class="d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:72px; height:72px; border-radius:50%; background:#f8f9fa;">
                        <img src="/assets/yummy/<?= htmlspecialchars($section->imageUrl ?? '') ?>"
                             alt="<?= htmlspecialchars($section->title ?? 'Step') ?>"
                             style="max-width:48px; max-height:48px; object-fit:contain;">
                    </div>
                    <p class="small text-muted px-2 mb-0"><?= htmlspecialchars($section->content ?? '') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
