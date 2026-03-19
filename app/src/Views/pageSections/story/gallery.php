<?php

/** @var \App\ViewModels\Story\StoryDetailPageViewModel $viewModel */

$galleryOne = $viewModel->galleryImages[0] ?? null;
$galleryTwo = $viewModel->galleryImages[1] ?? null;
$galleryThree = $viewModel->galleryImages[2] ?? null;
?>

<?php if ($viewModel->galleryTitle !== '' || $galleryOne !== null || $galleryTwo !== null || $galleryThree !== null): ?>
<section class="story-detail-gallery container">
    <?php if ($viewModel->galleryTitle !== ''): ?>
    <h2><?= htmlspecialchars($viewModel->galleryTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php endif; ?>

    <div class="story-detail-gallery__grid">
        <div class="story-detail-gallery__left">
            <?php if ($galleryOne !== null && $galleryOne->image !== ''): ?>
            <figure>
                <img src="<?= htmlspecialchars($galleryOne->image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryOne->altText, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($galleryOne->caption !== ''): ?>
                <figcaption><?= htmlspecialchars($galleryOne->caption, ENT_QUOTES, 'UTF-8') ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endif; ?>

            <?php if ($galleryTwo !== null && $galleryTwo->image !== ''): ?>
            <figure>
                <img src="<?= htmlspecialchars($galleryTwo->image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($galleryTwo->altText, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($galleryTwo->caption !== ''): ?>
                <figcaption><?= htmlspecialchars($galleryTwo->caption, ENT_QUOTES, 'UTF-8') ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endif; ?>
        </div>

        <?php if ($galleryThree !== null && $galleryThree->image !== ''): ?>
        <figure class="story-detail-gallery__right">
            <img src="<?= htmlspecialchars($galleryThree->image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($galleryThree->altText, ENT_QUOTES, 'UTF-8') ?>">
            <?php if ($galleryThree->caption !== ''): ?>
            <figcaption><?= htmlspecialchars($galleryThree->caption, ENT_QUOTES, 'UTF-8') ?></figcaption>
            <?php endif; ?>
        </figure>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
