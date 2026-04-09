<?php
/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeYummyViewModel;

$vm = HomeYummyViewModel::fromSection($section);
?>
<section class="hf-food py-5">
    <div class="hf-food-bg" aria-hidden="true">
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
        <span>FOOD FOOD FOOD</span>
    </div>

    <div class="cardy">
        <?php if ($vm->imagePath !== ''): ?>
        <div class="hf-food-pill">
            <img src="<?= htmlspecialchars($vm->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <?php endif; ?>

        <div class="hf-food-main">
            <?php if ($vm->title !== ''): ?>
            <h4><?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?></h4>
            <?php endif; ?>

            <?php if ($vm->subtitle !== ''): ?>
            <h3 class="hf-food-subtitle"><?= htmlspecialchars($vm->subtitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <?php endif; ?>

            <?php if ($vm->bodyHtml !== ''): ?>
            <div class="hf-food-body"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($vm->bodyHtml) ?></div>
            <?php endif; ?>

            <?php if ($vm->btnText !== '' && $vm->btnUrl !== ''): ?>
            <a class="hf-pillbtn hf-pillbtn--history mt-3" href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?>
                <span class="hf-pillbtn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke="#24140C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>
