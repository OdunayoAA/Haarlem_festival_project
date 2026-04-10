<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Artist\ArtistAlbum[] $albums
 */
?>

<section class="dance-artist-tracks">
    <h2 class="dance-artist-section-title">
        / <?= htmlspecialchars($section->title ?? 'Important tracks and albums') ?>
    </h2>

    <div class="dance-artist-tracks__grid">
        <?php foreach ($albums as $index => $album): ?>
            <?php
            $isLarge = $index === 1;
            $cardClass = $isLarge
                ? 'dance-artist-tracks__card dance-artist-tracks__card--large'
                : 'dance-artist-tracks__card';
            ?>
            <article class="<?= $cardClass ?>">
                <div class="dance-artist-tracks__image-wrap">
                    <img
                        src="<?= htmlspecialchars($album->coverImage ?? '') ?>"
                        alt="<?= htmlspecialchars($album->title) ?>"
                        class="dance-artist-tracks__image"
                    >

                    <a
                        href="<?= htmlspecialchars($album->listenUrl ?? '#') ?>"
                        class="dance-artist-tracks__play"
                        aria-label="Play <?= htmlspecialchars($album->title) ?>"
                    >
                        <span class="dance-artist-tracks__play-icon"></span>
                    </a>
                </div>

                <div class="dance-artist-tracks__content">
                    <h3 class="dance-artist-tracks__title">
                        <?= htmlspecialchars($album->title) ?>
                    </h3>

                    <p class="dance-artist-tracks__subtitle">
                        <?= htmlspecialchars($artist->name ?? '') ?>
                    </p>

                    <?php if (!empty($album->description)): ?>
                        <p class="dance-artist-tracks__meta-icon">
                            <span class="dance-artist-tracks__headphones">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3a8 8 0 0 0-8 8v5a3 3 0 0 0 3 3h1v-7H6v-1a6 6 0 1 1 12 0v1h-2v7h1a3 3 0 0 0 3-3v-5a8 8 0 0 0-8-8Zm-5 10h2v6H7a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1Zm8 0h2a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-2v-6Z"/>
                                </svg>
                            </span>
                            <?= htmlspecialchars($album->description) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
