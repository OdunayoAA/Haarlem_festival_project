<?php
require_once __DIR__ . '/_helpers.php';

$jazzSection = homeFindFirstSection($page->sections, 'jazz_card');
$danceSection = homeFindFirstSection($page->sections, 'dance_card');

if ($jazzSection === null && $danceSection === null) {
    return;
}

$jazzImagePath = $jazzSection !== null ? homeSectionImagePath($jazzSection->imageUrl) : '';
$danceImagePath = $danceSection !== null ? homeSectionImagePath($danceSection->imageUrl) : '';
?>
<section class="hf-night py-4">
    <div class="hf-night-grid">
        <?php if ($jazzSection !== null): ?>
        <article class="hf-night-card hf-night-card--jazz">
            <div class="hf-night-jazz-head">
                <?php if (($jazzSection->labelText ?? '') !== ''): ?>
                <span class="hf-night-tag"><?= htmlspecialchars((string) $jazzSection->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>

            <div class="hf-night-jazz-copy">
                <div>
                    <?php if (($jazzSection->title ?? '') !== ''): ?>
                    <h4><?= htmlspecialchars((string) $jazzSection->title, ENT_QUOTES, 'UTF-8') ?></h4>
                    <?php endif; ?>

                    <?php if (($jazzSection->content ?? '') !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $jazzSection->content) ?></div>
                    <?php endif; ?>
                </div>

                <?php if (($jazzSection->buttonText ?? '') !== '' && ($jazzSection->buttonUrl ?? '') !== ''): ?>
                <a class="btn btn-light hf-pillbtn" href="<?= htmlspecialchars((string) $jazzSection->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) $jazzSection->buttonText, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="hf-night-jazz-bottom">
                <?php if ($jazzImagePath !== ''): ?>
                <img src="<?= htmlspecialchars($jazzImagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars((string) ($jazzSection->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </div>
        </article>
        <?php endif; ?>

        <?php if ($danceSection !== null): ?>
        <article class="hf-night-card hf-night-card--late">
            <div class="hf-night-late-top">
                <?php if ($danceImagePath !== ''): ?>
                <img src="<?= htmlspecialchars($danceImagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars((string) ($danceSection->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </div>

            <div class="hf-night-late-copy">
                <div>
                    <?php if (($danceSection->labelText ?? '') !== ''): ?>
                    <span class="hf-night-tag"><?= htmlspecialchars((string) $danceSection->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>

                    <?php if (($danceSection->title ?? '') !== ''): ?>
                    <h4><?= htmlspecialchars((string) $danceSection->title, ENT_QUOTES, 'UTF-8') ?></h4>
                    <?php endif; ?>

                    <?php if (($danceSection->content ?? '') !== ''): ?>
                    <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $danceSection->content) ?></div>
                    <?php endif; ?>
                </div>

                <?php if (($danceSection->buttonText ?? '') !== '' && ($danceSection->buttonUrl ?? '') !== ''): ?>
                <a class="btn btn-light hf-pillbtn" href="<?= htmlspecialchars((string) $danceSection->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) $danceSection->buttonText, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>
        </article>
        <?php endif; ?>
    </div>
</section>