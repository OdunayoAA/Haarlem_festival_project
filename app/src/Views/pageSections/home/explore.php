<?php
/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$tiles = homeVisibleSectionsByType($page->sections, ['explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d']);
?>
<section class="py-4">
    <div class="hf-maroon">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <?php if (($section->labelText ?? '') !== ''): ?>
                <p class="hf-section-label text-white-50"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if (($section->title ?? '') !== ''): ?>
                <h2 class="text-white mb-3"><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h2>
                <?php endif; ?>

                <?php if (($section->content ?? '') !== ''): ?>
                <div class="text-white-50 mb-0">
                    <?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $section->content) ?>
                </div>
                <?php endif; ?>

                <?php if (($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== ''): ?>
                <a class="btn btn-light hf-pillbtn mt-3" href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <div class="hf-mini-grid">
                    <?php foreach ($tiles as $tile): ?>
                    <?php $tileImagePath = homeSectionImagePath($tile->imageUrl); ?>
                    <article class="hf-mini <?= $tileImagePath === '' ? 'plain' : '' ?>">
                        <?php if ($tileImagePath !== ''): ?>
                        <img src="<?= htmlspecialchars($tileImagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) ($tile->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>

                        <span class="txt">
                            <?php if (($tile->title ?? '') !== ''): ?>
                            <strong><?= htmlspecialchars((string) $tile->title, ENT_QUOTES, 'UTF-8') ?></strong>
                            <?php endif; ?>

                            <?php if (($tile->content ?? '') !== ''): ?>
                            <span><?= htmlspecialchars((string) $tile->content, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </span>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
