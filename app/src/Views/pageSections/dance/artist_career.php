<?php
/** @var \App\Models\Database\Content\PageSection $section */

$careerBg = null;
$careerImage = null;

foreach ($media as $item) {
    if (($item->mediaType ?? null) === 'career_bg' && $careerBg === null) {
        $careerBg = $item;
    }

    if (($item->mediaType ?? null) === 'career_image' && $careerImage === null) {
        $careerImage = $item;
    }
}

$bannerStyle = '';
if ($careerBg?->fileName) {
    $bannerStyle = "background-image: url('" . htmlspecialchars($careerBg->fileName, ENT_QUOTES) . "');";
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

    <div class="dance-artist-career__banner" style="<?= $bannerStyle ?> position: relative;">
        <div class="dance-artist-career__stats">
            <?php foreach ($stats as $stat): ?>
                <div class="dance-artist-career__stat">
                    <div class="dance-artist-career__value">
                        <?= htmlspecialchars($stat->statValue) ?>
                    </div>
                    <div class="dance-artist-career__label">
                        <?= htmlspecialchars($stat->statLabel) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($careerImage): ?>
            <img
                src="<?= htmlspecialchars($careerImage->fileName) ?>"
                alt="<?= htmlspecialchars($careerImage->altText ?? $artist->name) ?>"
                class="dance-artist-career__artist-image"
            >
        <?php endif; ?>
    </div>
</section>
