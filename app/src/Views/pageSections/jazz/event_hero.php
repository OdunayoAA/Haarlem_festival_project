<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Event|null $event */

$event = $section->event ?? null;
$titleText = trim((string) ($section->title ?? '')) !== ''
    ? (string) $section->title
    : ($event?->title ?? $page->title ?? 'Jazz Event');
$content = trim((string) ($section->content ?? '')) !== ''
    ? (string) $section->content
    : ($event?->description ?? '');
$imageUrl = trim((string) ($section->detail_hero ?? ''));
$buttonText = $section->buttonText ?? 'Back to main';
$buttonUrl = trim((string) ($section->buttonUrl ?? ''));
$videoUrl = $section->videoUrl ?? ($event?->promo_video_url ?? '');
$extension = strtolower(pathinfo($videoUrl, PATHINFO_EXTENSION));
$mimeType = match ($extension) {
    'mp4' => 'video/mp4',
    'webm' => 'video/webm',
    'ogv', 'ogg' => 'video/ogg',
    default => 'video/mp4',
};
?>

<section class="jazz-detail-hero">
    <div class="jazz-detail-hero__bg">
        <?php if ($imageUrl !== ''): ?>
        <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($titleText) ?>">
        <?php endif; ?>
    </div>

    <div class="jazz-detail-hero__overlay"></div>

    <div class="jazz-detail-hero__content-box">
        <?php if ($buttonUrl !== ''): ?>
        <a class="jazz-detail-hero__back" href="<?= htmlspecialchars($buttonUrl) ?>">
            <?= htmlspecialchars($buttonText) ?>
        </a>
        <?php endif; ?>

        <div class="jazz-detail-hero__bottom">
            <div class="jazz-detail-hero__content">
                <h1><?= htmlspecialchars($titleText) ?></h1>
                <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $content) ?></div>
            </div>

            <?php if ($videoUrl !== ''): ?>
            <div class="jazz-detail-video">
                <video class="frame-highlights" controls preload="metadata">
                    <source src="<?= htmlspecialchars($videoUrl) ?>" type="<?= htmlspecialchars($mimeType) ?>">
                    Your browser does not support the video tag.
                </video>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
