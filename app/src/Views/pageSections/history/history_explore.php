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

$heading = htmlspecialchars($section->title ?? '');
$label = htmlspecialchars($section->labelText ?? 'Explore');
$bodyText = $data['body_text'] ?? '';
$btnText = htmlspecialchars($section->buttonText ?? 'Book your Tickets');
$btnUrl = htmlspecialchars($section->buttonUrl ?? '#tickets');
$grid00Img = $resolveMediaPath($data['grid_0_0_image'] ?? '');
$grid00Text = htmlspecialchars($data['grid_0_0_text'] ?? '');
$grid01Text = htmlspecialchars($data['grid_0_1_text'] ?? '');
$grid10Text = htmlspecialchars($data['grid_1_0_text'] ?? '');
$grid11Img = $resolveMediaPath($data['grid_1_1_image'] ?? '');
$grid11Text = htmlspecialchars($data['grid_1_1_text'] ?? '');
?>

<section class="history-explore" id="explore">
    <div class="history-explore__inner">
        <div class="history-explore__left">
            <?php if ($label !== ''): ?>
            <span class="history-explore__label"><?= $label ?></span>
            <?php endif; ?>

            <h2 class="history-explore__heading"><?= nl2br($heading) ?></h2>

            <?php foreach (explode("\n\n", $bodyText) as $paragraph): ?>
            <p class="history-explore__body"><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
            <?php endforeach; ?>

            <a href="<?= $btnUrl ?>" class="history-btn">
                <?= $btnText ?>
                <span class="history-btn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>

        <div class="history-explore__right">
            <div class="history-explore__grid-card history-explore__grid-card--image">
                <?php if ($grid00Img !== ''): ?>
                <img src="<?= htmlspecialchars($grid00Img) ?>" alt="" loading="lazy">
                <?php endif; ?>
                <div class="history-explore__grid-overlay"><?= $grid00Text ?></div>
            </div>

            <div class="history-explore__grid-card history-explore__grid-card--text"><?= $grid01Text ?></div>
            <div class="history-explore__grid-card history-explore__grid-card--text"><?= $grid10Text ?></div>

            <div class="history-explore__grid-card history-explore__grid-card--image">
                <?php if ($grid11Img !== ''): ?>
                <img src="<?= htmlspecialchars($grid11Img) ?>" alt="" loading="lazy">
                <?php endif; ?>
                <div class="history-explore__grid-overlay"><?= $grid11Text ?></div>
            </div>
        </div>
    </div>
</section>
