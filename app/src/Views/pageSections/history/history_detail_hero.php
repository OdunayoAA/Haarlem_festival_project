<?php
/** @var \App\Models\PageSection $section */

use App\ViewModels\History\HistoryDetailHeroViewModel;

$vm = HistoryDetailHeroViewModel::fromSection($section);
?>

<section class="history-detail-hero">
    <div class="history-detail-hero__bg" data-bg="<?= htmlspecialchars($vm->bgImage, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></div>

    <div class="history-detail-hero__inner">
        <h1 class="history-detail-hero__title">
            <span class="history-detail-hero__title-line"><?= htmlspecialchars($vm->titleLine1, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="history-detail-hero__title-line"><?= htmlspecialchars($vm->titleLine2, ENT_QUOTES, 'UTF-8') ?></span>
        </h1>

        <a href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>" class="history-btn history-btn--primary">
            <?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?>
            <span class="history-btn__arrow">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </span>
        </a>
    </div>
    <a href="/history" class="history-detail-back">&larr; Back to History</a>
</section>

<script>
document.querySelectorAll('.history-detail-hero__bg[data-bg]').forEach(function(el) {
    el.style.backgroundImage = 'url(' + el.dataset.bg + ')';
});
</script>
