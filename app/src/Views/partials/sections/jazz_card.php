<?php
/** @var \App\Models\Database\Content\PageSection $section */
?>
<section class="py-4" style="background:#0d0b1f; color:#f5f5f5;">
    <div class="container">
        <div class="card bg-dark text-white border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0 align-items-center">
                <?php if (!empty($section->image_url ?? '')): ?>
                    <div class="col-md-5">
                        <div class="ratio ratio-4x3">
                            <img src="<?= htmlspecialchars($section->image_url) ?>" alt="<?= htmlspecialchars($section->title ?? '') ?>" class="img-fluid object-fit-cover">
                        </div>
                    </div>
                <?php endif; ?>
                <div class="col-md-7 p-4">
                    <span class="badge bg-warning text-dark mb-2">Jazz</span>
                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($section->title ?? '') ?></h4>
                    <?php if (!empty($section->content)): ?>
                        <p class="text-white-50 mb-0"><?= htmlspecialchars($section->content) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
