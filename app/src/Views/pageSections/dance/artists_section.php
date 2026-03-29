<?php /** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */ ?>
<?php $artists = $section->artists ?? []; ?>

<section class="dance-artists">
    <div class="dance-artists__inner">
        <h2 class="dance-section-title">
            / <?= htmlspecialchars($section->title ?? 'DJs of Haarlem Nights') ?>
        </h2>

        <div class="dance-artists__grid">
            <?php foreach ($artists as $artist): ?>
                <a href="/dance/artist/<?= htmlspecialchars($artist->slug ?? '') ?>" class="dance-artist-card">
                    <img
                        src="<?= htmlspecialchars($artist->imageUrl ?? $artist->image_url ?? '') ?>"
                        alt="<?= htmlspecialchars($artist->name ?? '') ?>"
                        class="dance-artist-card__image"
                    >
                    <h3 class="dance-artist-card__name">
                        <?= htmlspecialchars($artist->name ?? '') ?>
                    </h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
