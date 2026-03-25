<?php
/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$imagePath = homeSectionImagePath($section->imageUrl);
?>
<section class="py-4">
    <article class="hf-home-split hf-home-split--reverse">
        <div class="row g-4 align-items-center flex-lg-row-reverse">
            <div class="col-lg-7">
                <?php if ($imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </div>

            <div class="col-lg-5">
                <div class="hf-home-split__copy">
                    <?php if (($section->labelText ?? '') !== ''): ?>
                    <p class="hf-section-label"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if (($section->title ?? '') !== ''): ?>
                    <h3><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <?php endif; ?>

                    <?php if (($section->content ?? '') !== ''): ?>
                    <div class="hf-home-split__body"><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $section->content) ?></div>
                    <?php endif; ?>

                    <?php if (($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== ''): ?>
                    <a class="btn btn-dark hf-pillbtn mt-3" href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </article>
</section>