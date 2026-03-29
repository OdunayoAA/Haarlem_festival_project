<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Image[] $images */

$images = $section->images ?? [];
$titleText = $section->title ?? 'Gallery';
$emptyText = $section->content ?? 'Gallery coming soon.';
?>

<section class="gallery-section py-5">
    <div class="container">
        <div class="section-header-container">
            <h2 class="gallery-heading"><?= htmlspecialchars($titleText) ?></h2>
            <?php if ($emptyText !== '' && !empty($images)): ?>
            <p class="text-muted mb-0"><?= htmlspecialchars($emptyText) ?></p>
            <?php endif; ?>
        </div>

        <?php if (empty($images)): ?>
        <p class="text-muted mb-0"><?= htmlspecialchars($emptyText) ?></p>
        <?php else: ?>
        <div class="gallery-container">
            <?php foreach ($images as $img): ?>
            <div class="gallery-card">
                <img src="<?= htmlspecialchars($img->fileName); ?>" alt="<?= htmlspecialchars($img->imageType); ?>">
                <?php if ($img->imageType !== ''): ?>
                <span class="gallery-label"><?= htmlspecialchars($img->imageType); ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
