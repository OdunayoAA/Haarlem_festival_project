<?php
/** @var \App\Models\PageSection $section */

$careerBanner = null;

foreach ($media as $item) {
    if (($item->mediaType ?? null) === 'career_banner') {
        $careerBanner = $item;
        break;
    }
}
?>

<section class="dance-artist-career">
    <h2 class="dance-artist-section-title">
        / <?= htmlspecialchars($section->title ?? 'Career Highlights') ?>
    </h2>

    <div class="dance-artist-career__text">
        <?php foreach (preg_split("/\n\s*\n/", trim((string)($section->content ?? ''))) as $paragraph): ?>
            <?php if (trim($paragraph) !== ''): ?>
                <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($careerBanner): ?>
        <div class="dance-artist-career__banner">
            <img
                src="<?= htmlspecialchars($careerBanner->fileName) ?>"
                alt="<?= htmlspecialchars($careerBanner->altText ?? 'Career highlights banner') ?>"
                class="dance-artist-career__banner-image"
            >
        </div>
    <?php endif; ?>
</section>