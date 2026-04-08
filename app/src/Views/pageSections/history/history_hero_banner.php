<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryHeroBannerViewModel;

$vm = HistoryHeroBannerViewModel::fromSection($section);
?>

<section class="history-hero">
    <div class="history-hero__bg" data-bg="<?= htmlspecialchars($vm->bgImage, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></div>

    <div class="history-hero__inner">
        <div class="history-hero__left">
            <div class="history-hero__title">
                <span class="history-hero__title-top"><?= htmlspecialchars($vm->heroTextTop, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="history-hero__title-middle"><?= htmlspecialchars($vm->heroTextMiddle, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="history-hero__title-bottom"><?= htmlspecialchars($vm->heroTextBottom, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <a href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>" class="history-btn">
                <?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?>
                <span class="history-btn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>
        </div>

        <div class="history-hero__right">
            <div class="history-hero__sphere">
                <?php if ($vm->sphereImage !== ''): ?>
                    <img src="<?= htmlspecialchars($vm->sphereImage, ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($vm->sphereCaption, ENT_QUOTES, 'UTF-8') ?>"
                         loading="lazy">
                <?php endif; ?>
                <?php if ($vm->sphereCaption !== ''): ?>
                    <div class="history-hero__sphere-caption"><?= htmlspecialchars($vm->sphereCaption, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.history-hero__bg[data-bg]').forEach(function(element) {
    var url = element.getAttribute('data-bg');
    if (url) {
        element.style.backgroundImage = 'url(' + url + ')';
    }
});
</script>
