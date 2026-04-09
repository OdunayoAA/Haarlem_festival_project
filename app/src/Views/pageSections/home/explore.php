<?php
/** @var \App\Models\Database\Content\PageSection $section */
/** @var \App\Models\Database\Content\PageSection[] $sections */

use App\ViewModels\Home\HomeExploreViewModel;

$vm = HomeExploreViewModel::fromSection($section, $sections);
?>
<section class="py-4">
    <div class="hf-maroon">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <?php if ($vm->labelText !== ''): ?>
                <p class="hf-section-label"><?= htmlspecialchars($vm->labelText, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($vm->title !== ''): ?>
                <h2 class="text-white mb-3"><?= nl2br(htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8')) ?></h2>
                <?php endif; ?>

                <?php if ($vm->bodyHtml !== ''): ?>
                <div class="text-white-50 mb-0">
                    <?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($vm->bodyHtml) ?>
                </div>
                <?php endif; ?>

                <?php if ($vm->btnText !== '' && $vm->btnUrl !== ''): ?>
                <a class="hf-pillbtn mt-3" href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <span><?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="hf-pillbtn__arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12h14M12 5l7 7-7 7" stroke="#1b1b1b" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </a>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <div class="hf-mini-grid">
                    <?php foreach ($vm->tiles as $tile): ?>
                        <article class="hf-mini">
                            <?php if ($tile->imagePath !== ''): ?>
                                <img src="<?= htmlspecialchars($tile->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($tile->content, ENT_QUOTES, 'UTF-8') ?>">
                            <?php endif; ?>

                            <span class="txt">
                                <?= htmlspecialchars($tile->content, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
