<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$resolveMediaPath = static function (?string $path): string {
    $value = trim((string) $path);
    if ($value === '') {
        return '';
    }
    if (preg_match('#^(?:/|https?://|//|data:)#i', $value) === 1) {
        return $value;
    }
    return '/assets/history/' . ltrim($value, '/');
};

$cardImage = $resolveMediaPath($data['card_image'] ?? '');
$cardBullet = htmlspecialchars($data['card_bullet_text'] ?? '');
$cardHeading = htmlspecialchars($data['card_heading'] ?? '');
$aboutBody = htmlspecialchars($data['about_body'] ?? '');
$heading = htmlspecialchars($section->title ?? '');
$label = htmlspecialchars($section->labelText ?? 'About');
?>

<section class="history-about history-section" id="about">
    <div class="history-about__inner">
        <div class="history-about__card">
            <?php if ($cardImage !== ''): ?>
            <img class="history-about__card-image" src="<?= htmlspecialchars($cardImage) ?>" alt="<?= $cardHeading ?>" loading="lazy">
            <?php endif; ?>
            <div class="history-about__card-border">
                <div class="history-about__card-blur">
                    <div class="history-about__card-bullet">
                        <span class="history-about__card-bullet-dot"></span>
                        <?= $cardBullet ?>
                    </div>
                    <div class="history-about__card-heading"><?= $cardHeading ?></div>
                </div>
            </div>
        </div>

        <div class="history-about__text">
            <?php if ($label !== ''): ?>
            <span class="history-about__label"><?= $label ?></span>
            <?php endif; ?>

            <h2 class="history-about__heading"><?= nl2br($heading) ?></h2>
            <p class="history-about__body"><?= nl2br($aboutBody) ?></p>
        </div>
    </div>
</section>
