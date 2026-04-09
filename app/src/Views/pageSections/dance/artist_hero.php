<?php
/** @var \App\Models\Database\Content\PageSection $section */

$heroImage = null;
$topSongs = [];
$topAlbums = [];

foreach ($media as $item) {
    if (($item->mediaType ?? null) === 'hero' && $heroImage === null) {
        $heroImage = $item;
    }

    if (($item->mediaType ?? null) === 'top_song') {
        $topSongs[] = $item;
    }

    if (($item->mediaType ?? null) === 'top_album') {
        $topAlbums[] = $item;
    }
}
?>

<a href="/dance" class="dance-artist-page__back">&larr; Back to Dance</a>

<section class="dance-artist-hero">
    <div class="dance-artist-hero__side dance-artist-hero__side--left">
        <h2 class="dance-artist-hero__side-title">
            <?= htmlspecialchars($section->subtitle ?? 'Top Songs') ?>
        </h2>

        <div class="dance-artist-hero__covers dance-artist-hero__covers--left">
            <?php foreach (array_slice($topSongs, 0, 3) as $index => $item): ?>
            <img
                src="<?= htmlspecialchars($item->fileName) ?>"
                alt="<?= htmlspecialchars($item->altText ?? 'Top song') ?>"
                class="dance-artist-hero__cover dance-artist-hero__cover--<?= $index + 1 ?>"
            >
            <?php endforeach; ?>
        </div>
    </div>

    <div class="dance-artist-hero__center">
        <div class="dance-artist-hero__image-wrap">
            <?php if ($heroImage?->fileName !== null && $heroImage->fileName !== ''): ?>
            <img
                src="<?= htmlspecialchars($heroImage->fileName) ?>"
                alt="<?= htmlspecialchars($artist->name ?? 'Artist') ?>"
                class="dance-artist-hero__image"
            >
            <?php endif; ?>

            <div class="dance-artist-hero__caption">
                <h1 class="dance-artist-hero__name">
                    <?= htmlspecialchars($artist->name ?? '') ?>
                </h1>

                <?php if (($section->buttonUrl ?? '') !== ''): ?>
                <a href="<?= htmlspecialchars($section->buttonUrl) ?>" class="dance-artist-hero__button">
                    <?= htmlspecialchars($section->buttonText ?? 'SEE EVENT SCHEDULE') ?>
                    <span class="dance-artist-hero__button-icon">&rarr;</span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="dance-artist-hero__side dance-artist-hero__side--right">
        <h2 class="dance-artist-hero__side-title">
            <?= htmlspecialchars($section->labelText ?? 'Top Albums') ?>
        </h2>

        <div class="dance-artist-hero__covers dance-artist-hero__covers--right">
            <?php foreach (array_slice($topAlbums, 0, 3) as $index => $item): ?>
            <img
                src="<?= htmlspecialchars($item->fileName) ?>"
                alt="<?= htmlspecialchars($item->altText ?? 'Top album') ?>"
                class="dance-artist-hero__cover dance-artist-hero__cover--<?= $index + 1 ?>"
            >
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="dance-artist-page__intro">
    <p><?= nl2br(htmlspecialchars($section->content ?? '')) ?></p>
</section>
