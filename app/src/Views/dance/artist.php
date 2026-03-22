<?php
require __DIR__ . '/../partials/head.php';

?>
<link rel="stylesheet" href="/css/dance/danceArtist.css">
<?php
require __DIR__ . '/../partials/navbar.php';

$artistDescription = \App\Services\Cms\Text\CmsTextSanitizer::render((string) ($artist->short_description ?? ''));
?>

<section class="dance-artist-page">
    <div class="dance-artist-page__inner">

        <a href="/dance" class="dance-artist-page__back">← Back to main</a>

        <section class="dance-artist-hero">
            <div class="dance-artist-hero__side dance-artist-hero__side--left">
                <h2 class="dance-artist-hero__side-title">Top Songs</h2>

                <div class="dance-artist-hero__stack">
                    <img src="/assets/dance/mock/i-could-be-the-one.jpg" alt="Top song" class="dance-artist-hero__stack-img">
                    <img src="/assets/dance/mock/toulouse.jpg" alt="Top song" class="dance-artist-hero__stack-img">
                    <img src="/assets/dance/mock/dynamite.jpg" alt="Top song" class="dance-artist-hero__stack-img">
                </div>
            </div>

            <div class="dance-artist-hero__center">
                <?php if (!empty($artist->image_url)): ?>
                    <img
                        src="<?= htmlspecialchars($artist->image_url) ?>"
                        alt="<?= htmlspecialchars($artist->name) ?>"
                        class="dance-artist-hero__image"
                    >
                <?php endif; ?>

                <div class="dance-artist-hero__overlay">
                    <h1 class="dance-artist-hero__name">
                        <?= htmlspecialchars($artist->name) ?>
                    </h1>

                    <a href="#artist-schedule" class="dance-artist-hero__button">
                        SEE EVENT SCHEDULE
                    </a>
                </div>
            </div>

            <div class="dance-artist-hero__side dance-artist-hero__side--right">
                <h2 class="dance-artist-hero__side-title">Top Albums</h2>

                <div class="dance-artist-hero__stack">
                    <img src="/assets/dance/mock/top-album-1.jpg" alt="Top album" class="dance-artist-hero__stack-img">
                    <img src="/assets/dance/mock/top-album-2.jpg" alt="Top album" class="dance-artist-hero__stack-img">
                    <img src="/assets/dance/mock/top-album-3.jpg" alt="Top album" class="dance-artist-hero__stack-img">
                </div>
            </div>
        </section>

        <section class="dance-artist-intro">
            <div class="dance-artist-intro__text">
                <?= $artistDescription ?>
            </div>
        </section>

        <section class="dance-artist-highlights">
            <h2 class="dance-artist-section-title">/ Career Highlights</h2>

            <div class="dance-artist-highlights__text">
                <?= $artistDescription ?>
            </div>
        </section>

        <section id="artist-schedule" class="dance-artist-schedule">
            <h2 class="dance-artist-section-title">/ Event Schedule</h2>

            <div class="dance-artist-schedule__list">
                <?php foreach ($sessions as $session): ?>
                    <article class="dance-artist-schedule__item">
                        <div class="dance-artist-schedule__info">
                            <p class="dance-artist-schedule__datetime">
                                <?= htmlspecialchars($session['session_date']) ?>
                                •
                                <?= htmlspecialchars(substr($session['start_time'], 0, 5)) ?>
                                -
                                <?= htmlspecialchars(substr($session['end_time'], 0, 5)) ?>
                            </p>

                            <h3 class="dance-artist-schedule__event">
                                <?= htmlspecialchars($session['event_title']) ?>
                            </h3>

                            <p class="dance-artist-schedule__location">
                                <?= htmlspecialchars($session['location_name']) ?>
                                <?php if (!empty($session['address'])): ?>
                                    , <?= htmlspecialchars($session['address']) ?>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="dance-artist-schedule__action">
                            <button type="button" class="dance-artist-schedule__button">
                                Add to cart
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>


