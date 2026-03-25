<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$basePath = '/assets/history/';

$image   = $basePath . ($data['image'] ?? '');
$caption = htmlspecialchars($data['image_caption'] ?? '');
$body    = $data['body'] ?? '';
$title   = htmlspecialchars($section->title ?? '');
?>

<section class="history-detail-section history-detail-section--reversed">
    <div class="history-detail-section__inner history-detail-section__inner--reversed">
        
        <div class="history-detail-section__text">
            <h2 class="history-detail-section__title"><?= nl2br($title) ?></h2>

            <div class="history-detail-section__body">
                <?php foreach (explode("\n\n", $body) as $para): ?>
                    <p><?= nl2br(htmlspecialchars(trim($para))) ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="history-detail-section__media">
            <div class="history-detail-section__image-wrap">
                <img src="<?= $image ?>" alt="<?= $caption ?>" loading="lazy">
                <?php if ($caption): ?>
                    <div class="history-detail-section__caption"><?= $caption ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
