<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$basePath = '/assets/history/';

$line1  = htmlspecialchars($data['title_line1'] ?? '');
$line2  = htmlspecialchars($data['title_line2'] ?? '');
$bgImg  = $basePath . ($section->imageUrl ?? '');
$btnText = htmlspecialchars($section->buttonText ?? 'Book a Tour');
$btnUrl  = htmlspecialchars($section->buttonUrl ?? '/history/#tickets');
?>

<section class="history-detail-hero">
    <div class="history-detail-hero__bg" style="background-image: url('<?= $bgImg ?>');" aria-hidden="true"></div>

    <div class="history-detail-hero__inner">
        <h1 class="history-detail-hero__title">
            <span class="history-detail-hero__title-line"><?= $line1 ?></span>
            <span class="history-detail-hero__title-line"><?= $line2 ?></span>
        </h1>

        <a href="<?= $btnUrl ?>" class="history-btn" style="background: #FFBD7B; color: #24140C;">
            <?= $btnText ?>
            <span class="history-btn__arrow" style="background: rgba(36,20,12,.12);">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#24140C">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </span>
        </a>
    </div>
    <a href="/history" class="history-detail-back">&larr; Back to History</a>
</section>
