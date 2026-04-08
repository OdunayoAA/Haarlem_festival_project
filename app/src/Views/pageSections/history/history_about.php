<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryAboutViewModel;

$vm = HistoryAboutViewModel::fromSection($section);
?>

<section class="history-about history-section" id="about">
    <div class="history-about__inner">
        <div class="history-about__card" data-bg="<?= htmlspecialchars($vm->cardImage, ENT_QUOTES, 'UTF-8') ?>">
            <div class="history-about__card-border">
                <div class="history-about__card-blur">
                    <?php if ($vm->cardBulletText !== ''): ?>
                        <div class="history-about__card-bullet">
                            <span class="history-about__card-bullet-dot"></span>
                            <?= htmlspecialchars($vm->cardBulletText, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($vm->cardHeading !== ''): ?>
                        <div class="history-about__card-heading"><?= htmlspecialchars($vm->cardHeading, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="history-about__text">
            <?php if ($vm->label !== ''): ?>
                <span class="history-about__label"><?= htmlspecialchars($vm->label, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <?php if ($vm->heading !== ''): ?>
                <h2 class="history-about__heading"><?= nl2br(htmlspecialchars($vm->heading, ENT_QUOTES, 'UTF-8')) ?></h2>
            <?php endif; ?>

            <?php if ($vm->aboutBody !== ''): ?>
                <p class="history-about__body"><?= nl2br(htmlspecialchars($vm->aboutBody, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.history-about__card[data-bg]').forEach(function(element) {
    var url = element.getAttribute('data-bg');
    if (url) {
        element.style.backgroundImage = 'url(' + url + ')';
    }
});
</script>
