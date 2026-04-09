<?php
/** @var \App\Models\Database\Content\PageSection $section */
?>
<section class="py-4 bg-white">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0 align-items-center">
                <div class="col-md-7 p-4">
                    <span class="badge bg-secondary-subtle text-secondary mb-2">Stories</span>
                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($section->title ?? '') ?></h4>
                    <?php if (!empty($section->content)): ?>
                        <p class="text-muted mb-0"><?= htmlspecialchars($section->content) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <?php if (!empty($section->image_url ?? '')): ?>
                        <div class="ratio ratio-4x3">
                            <img src="<?= htmlspecialchars($section->image_url) ?>" alt="<?= htmlspecialchars($section->title ?? '') ?>" class="img-fluid object-fit-cover">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
