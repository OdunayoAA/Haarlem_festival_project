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

$line1 = htmlspecialchars($data['title_line1'] ?? '');
$line2 = htmlspecialchars($data['title_line2'] ?? '');
$bgImg = $resolveMediaPath($section->imageUrl ?? '');
$eventId = (int) ($page->eventId ?? $section->event?->id ?? 0);
$btnText = htmlspecialchars($section->buttonText ?? 'Book a Tour');
$btnUrl = htmlspecialchars($section->buttonUrl ?? ($eventId > 0 ? '/cart?event=' . urlencode((string) $eventId) : '/history/#tickets'));
?>

<section class="history-detail-hero">
    <?php if ($bgImg !== ''): ?>
    <img class="history-detail-hero__bg-image" src="<?= htmlspecialchars($bgImg) ?>" alt="" aria-hidden="true">
    <?php endif; ?>

    <div class="history-detail-hero__inner">
        <h1 class="history-detail-hero__title">
            <span class="history-detail-hero__title-line"><?= $line1 ?></span>
            <span class="history-detail-hero__title-line"><?= $line2 ?></span>
        </h1>

        <a href="<?= $btnUrl ?>" class="history-btn history-btn--primary">
            <?= $btnText ?>
            <span class="history-btn__arrow">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#24140C"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </span>
        </a>
    </div>
    <a href="/history" class="history-detail-back">&larr; Back to History</a>
</section>
