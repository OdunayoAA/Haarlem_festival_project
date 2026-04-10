<?php
/** @var \App\Models\Database\Content\PageSection $section */

$galleryImages = [];

foreach ($media as $item) {
    if (($item->mediaType ?? null) === 'gallery') {
        $galleryImages[] = $item;
    }
}
?>

<section class="dance-artist-gallery">
    <h2 class="dance-artist-section-title">
        / <?= htmlspecialchars($section->title ?? 'Gallery') ?>
    </h2>

    <?php if (!empty($galleryImages)): ?>
        <div class="dance-artist-gallery__grid">
            <?php foreach ($galleryImages as $image): ?>
                <img
                    src="<?= htmlspecialchars($image->fileName) ?>"
                    alt="<?= htmlspecialchars($image->altText ?? 'Gallery image') ?>"
                    class="dance-artist-gallery__image"
                >
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
