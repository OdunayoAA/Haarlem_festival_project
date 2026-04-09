<?php
/** @var \App\Models\Database\Content\PageSection $section */
?>
<section class="py-4" style="background:#f0e8ff;">
    <div class="container">
        <div class="card border-0 rounded-4 overflow-hidden shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-4">
                    <?php if (!empty($section->image_url ?? '')): ?>
                        <div class="ratio ratio-4x3">
                            <img src="<?= htmlspecialchars($section->image_url) ?>" alt="<?= htmlspecialchars($section->title ?? '') ?>" class="img-fluid object-fit-cover">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8 p-4">
                    <span class="badge bg-primary-subtle text-primary mb-2">Dance</span>
                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($section->title ?? '') ?></h4>
                    <?php if (!empty($section->content)): ?>
                        <p class="text-muted mb-0"><?= htmlspecialchars($section->content) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
