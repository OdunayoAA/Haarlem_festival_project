
<?php
/** @var \App\Models\PageSection $section */

use App\ViewModels\History\HistoryDetailSectionViewModel;

$vm = HistoryDetailSectionViewModel::fromSection($section, hasBorder: true);
?>

<section class="history-detail-section history-detail-section--explore">
    <div class="history-detail-section__inner">
        <div class="history-detail-section__media">
            <div class="history-detail-section__image-wrap">
                <img src="<?= htmlspecialchars($vm->image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($vm->imageCaption, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                <?php if ($vm->imageCaption !== ''): ?>
                    <div class="history-detail-section__caption"><?= htmlspecialchars($vm->imageCaption, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="history-detail-section__text">
            <h2 class="history-detail-section__title"><?= nl2br(htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8')) ?></h2>

            <?php if ($vm->badge !== null): ?>
                <span class="history-detail-section__badge"><?= htmlspecialchars($vm->badge, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>

            <div class="history-detail-section__body <?= $vm->hasBorder ? 'history-detail-section__body--bordered' : '' ?>">
                <?php foreach ($vm->bodyParagraphs() as $para): ?>
                    <p><?= nl2br(htmlspecialchars($para, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

