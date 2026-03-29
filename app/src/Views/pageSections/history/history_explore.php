<?php
/** @var \App\Models\PageSection $section */

use App\ViewModels\History\HistoryExploreViewModel;

$vm = HistoryExploreViewModel::fromSection($section);
?>

<section class="history-explore" id="explore">
    <div class="history-explore__inner">
        <div class="history-explore__left">
            <?php if ($vm->label !== ''): ?>
                <span class="history-explore__label"><?= htmlspecialchars($vm->label, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <h2 class="history-explore__heading"><?= nl2br(htmlspecialchars($vm->heading, ENT_QUOTES, 'UTF-8')) ?></h2>

            <?php foreach ($vm->bodyParagraphs() as $para): ?>
                <p class="history-explore__body"><?= nl2br(htmlspecialchars($para, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endforeach; ?>

            <a href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>" class="history-btn">
                <?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?>
                <span class="history-btn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>
        </div>

        <div class="history-explore__right">
            <div class="history-explore__grid-card history-explore__grid-card--image">
                <img src="<?= htmlspecialchars($vm->grid00Image, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy">
                <div class="history-explore__grid-overlay"><?= htmlspecialchars($vm->grid00Text, ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="history-explore__grid-card history-explore__grid-card--text">
                <?= htmlspecialchars($vm->grid01Text, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="history-explore__grid-card history-explore__grid-card--text">
                <?= htmlspecialchars($vm->grid10Text, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="history-explore__grid-card history-explore__grid-card--image">
                <img src="<?= htmlspecialchars($vm->grid11Image, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy">
                <div class="history-explore__grid-overlay"><?= htmlspecialchars($vm->grid11Text, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>
</section>