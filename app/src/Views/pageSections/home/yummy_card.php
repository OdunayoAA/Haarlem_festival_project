<?php
/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$imagePath = homeSectionImagePath($section->imageUrl);
?>
<section class="hf-food py-5">
    <div class="hf-food-bg" aria-hidden="true">
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
    </div>

    <div class="cardy">
        <?php if ($imagePath !== ''): ?>
        <div class="hf-food-pill">
            <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <?php endif; ?>

        <div class="hf-food-main">
            <?php if (($section->labelText ?? '') !== ''): ?>
            <p class="hf-section-label mb-2"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($section->title ?? '') !== ''): ?>
            <h4><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h4>
            <?php endif; ?>

            <?php if (($section->content ?? '') !== ''): ?>
            <div class="hf-food-body"><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $section->content) ?></div>
            <?php endif; ?>

            <?php if (($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== ''): ?>
            <a class="btn btn-dark hf-pillbtn mt-3" href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>