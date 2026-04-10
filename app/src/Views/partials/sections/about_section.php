<?php
/** @var \App\Models\Database\Content\PageSection $section */
$imageUrl = trim((string) ($section->imageUrl ?? ''));
$labelText = trim((string) ($section->labelText ?? ''));
$content = trim((string) ($section->content ?? ''));
$columnClass = $imageUrl !== '' ? 'col-lg-6' : 'col-12';
?>
<section class="py-4 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <?php if ($imageUrl !== ''): ?>
                <div class="col-lg-6">
                    <img src="<?= htmlspecialchars($imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? '') ?>"
                         class="img-fluid rounded-4 shadow">
                </div>
            <?php endif; ?>
            <div class="<?= htmlspecialchars($columnClass) ?>">
                <?php if ($labelText !== ''): ?>
                <p class="text-uppercase small fw-semibold text-muted mb-2"><?= htmlspecialchars($labelText) ?></p>
                <?php endif; ?>
                <h2 class="fw-bold mb-3 about-section-title"><?= htmlspecialchars($section->title ?? '') ?></h2>
                <?php if ($content !== ''): ?>
                <p class="text-muted about-section-text mb-0"><?= nl2br(htmlspecialchars($content)) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
