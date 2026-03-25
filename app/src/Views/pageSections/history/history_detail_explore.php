<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$basePath = '/assets/history/';

$image   = $basePath . ($data['image'] ?? '');
$caption = htmlspecialchars($data['image_caption'] ?? '');
$body    = $data['body'] ?? '';
$title   = htmlspecialchars($section->title ?? '');
$badge   = htmlspecialchars($section->labelText ?? 'Explore');
?>

<section class="history-detail-section history-detail-section--explore">
    <div class="history-detail-section__inner">
        <div class="history-detail-section__media">
            <div class="history-detail-section__image-wrap">
                <img src="<?= $image ?>" alt="<?= $caption ?>" loading="lazy">
                <?php if ($caption): ?>
                    <div class="history-detail-section__caption"><?= $caption ?></div>
                <?php endif; ?>
            </div>
        </div>

      
        <div class="history-detail-section__text">

            <h2 class="history-detail-section__title"><?= nl2br($title) ?></h2>

             <?php if ($badge): ?>
                <span class="history-detail-section__badge"><?= $badge ?></span>
            <?php endif; ?>

            <div class="history-detail-section__body history-detail-section__body--bordered">
                <?php foreach (explode("\n\n", $body) as $para): ?>
                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
