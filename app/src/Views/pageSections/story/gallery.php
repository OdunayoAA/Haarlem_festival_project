<?php

/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$galleryOne = $section->storyGalleryImages[0] ?? null;
$galleryTwo = $section->storyGalleryImages[1] ?? null;
$galleryThree = $section->storyGalleryImages[2] ?? null;
?>

<?php if (($section->title ?? '') !== '' || $galleryOne !== null || $galleryTwo !== null || $galleryThree !== null): ?>
<section class="story-detail-gallery container">
    <?php if (($section->title ?? '') !== ''): ?>
    <h2><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php endif; ?>

    <div class="story-detail-gallery__grid">
        <div class="story-detail-gallery__left">
            <?php if ($galleryOne !== null && $galleryOne->image !== ''): ?>
            <figure>
                <img src="<?= htmlspecialchars($galleryOne->image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryOne->altText, ENT_QUOTES, 'UTF-8') ?>">
            </figure>
            <?php endif; ?>

            <?php if ($galleryTwo !== null && $galleryTwo->image !== ''): ?>
            <figure>
                <img src="<?= htmlspecialchars($galleryTwo->image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryTwo->altText, ENT_QUOTES, 'UTF-8') ?>">
            </figure>
            <?php endif; ?>
        </div>

        <?php if ($galleryThree !== null && $galleryThree->image !== ''): ?>
        <figure class="story-detail-gallery__right">
            <img src="<?= htmlspecialchars($galleryThree->image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($galleryThree->altText, ENT_QUOTES, 'UTF-8') ?>">
        </figure>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
