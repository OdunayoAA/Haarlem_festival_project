<?php
/** @var \App\Models\Database\Content\PageSection $section */
$images    = $section->images ?? [];
$titleText = $section->title   ?? 'Gallery';
$emptyText = $section->content ?? 'Gallery coming soon.';
?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4"><?= htmlspecialchars($titleText) ?></h2>

        <?php if (empty($images)): ?>
        <p class="text-muted"><?= htmlspecialchars($emptyText) ?></p>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($images as $img): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm">
                    <img src="<?= htmlspecialchars($img->fileName) ?>"
                         alt="<?= htmlspecialchars($img->imageType) ?>"
                         class="img-fluid object-fit-cover">
                </div>
                <?php if ($img->imageType !== ''): ?>
                <p class="text-muted small text-center mt-1 mb-0"><?= htmlspecialchars($img->imageType) ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
