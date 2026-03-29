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

            <?php if (($section->subtitle ?? '') !== ''): ?>
            <p class="hf-food-sub"><?= htmlspecialchars((string) $section->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (($section->content ?? '') !== ''): ?>
            <div class="hf-food-body"><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $section->content) ?></div>
            <?php endif; ?>

            <?php if (($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== ''): ?>
            <a class="hf-pillbtn hf-pillbtn--history mt-3" href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
                <span class="hf-pillbtn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke="#24140C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>