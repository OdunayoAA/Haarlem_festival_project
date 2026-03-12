<?php
require __DIR__ . '/../partials/head.php';
?>
<link rel="stylesheet" href="/css/dance/dance.css">
<?php
require __DIR__ . '/../partials/navbar.php';


 // finds one section object by section_type from the sections array.


function findSection(array $sections, string $type)
{
    foreach ($sections as $section) {
        if ($section->section_type === $type) {
            return $section;
        }
    }

    return null;
}

// Load CMS-driven sections from DB
$hero = findSection($sections, 'hero');
$about = findSection($sections, 'about');
$passesIntro = findSection($sections, 'passes_intro');
?>

<section class="dance-page">

    <!-- HERO SECTION -->
    <section class="dance-hero">
        <div
            class="dance-hero__background"
            style="background-image: url('<?= htmlspecialchars($hero->image_url ?? '/assets/dance/hero-bg.jpg') ?>');">
        </div>

        <div class="dance-hero__overlay"></div>

        <div class="dance-hero__content">
            <p class="dance-hero__small">THE</p>
            <h1 class="dance-hero__title">DANCE!</h1>
            <p class="dance-hero__subtitle">OF HAARLEM</p>

            <?php if (!empty($hero->content)): ?>
                <p class="dance-hero__text">
                    <?= nl2br(htmlspecialchars($hero->content)) ?>
                </p>
            <?php endif; ?>

            <a href="#dance-events" class="dance-hero__button">
                SEE THE FESTIVAL’S DANCE EVENTS
            </a>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="dance-about">
        <div class="dance-about__inner">
            <div class="dance-about__media">
                <div class="dance-about__image-wrap">
                    <img
                        src="<?= htmlspecialchars($about->image_url ?? '/assets/dance/about-dance.jpg') ?>"
                        alt="Dance mixing console"
                        class="dance-about__image"
                    >

                    <div class="dance-about__image-frame"></div>

                    <!-- Decorative card on the image -->
                    <div class="dance-about__image-card">
                        <p class="dance-about__image-label">● Where flavor meets experience</p>
                        <h3 class="dance-about__image-title">A Taste of Drive</h3>
                    </div>
                </div>
            </div>

            <div class="dance-about__content">
                <span class="dance-about__label">About</span>

                <h2 class="dance-about__title">
                    <?= htmlspecialchars($about->title ?? 'The DANCE Experience') ?>
                </h2>

                <div class="dance-about__text">
                    <?php
                    // Split DB content into paragraphs by empty line
                    $aboutParagraphs = preg_split("/\n\s*\n/", trim((string)($about->content ?? '')));
                    ?>

                    <?php foreach ($aboutParagraphs as $paragraph): ?>
                        <?php if (trim($paragraph) !== ''): ?>
                            <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ARTISTS SECTION -->
    <section class="dance-artists">
        <div class="dance-artists__inner">
            <h2 class="dance-section-title">/ DJs of Haarlem Nights</h2>

            <div class="dance-artists__grid">
                <?php foreach ($artists as $artist): ?>
                    <a href="/dance/artist/<?= htmlspecialchars($artist->slug ?? '') ?>" class="dance-artist-card">
                        <img
                            src="<?= htmlspecialchars($artist->image_url ?? '') ?>"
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

    <!-- PROGRAM SCHEDULE -->
    <section id="dance-events" class="dance-program">
        <div class="dance-program__inner">
            <div class="dance-program__header">
                <h2 class="dance-section-title">/ Program Schedule</h2>

                <!-- Tabs used by JS filter -->
                <div class="dance-program__tabs">
                    <button type="button" class="dance-program__tab is-active" data-day="all">All Days</button>
                    <button type="button" class="dance-program__tab" data-day="friday">Friday</button>
                    <button type="button" class="dance-program__tab" data-day="saturday">Saturday</button>
                    <button type="button" class="dance-program__tab" data-day="sunday">Sunday</button>
                </div>
            </div>

            <div class="dance-program__grid">
                <?php foreach ($programCards as $card): ?>
                    <?php
                    // Artists assigned to this event
                    $eventArtists = $artistsByEvent[$card['slug']] ?? [];

                    // If event has more than one artist, open popup instead of direct artist page
                    $isMultiArtistEvent = count($eventArtists) > 1;

                    // Used by tab filter JS
                    $day = strtolower(date('l', strtotime($card['session_date'])));
                    ?>

                    <article class="dance-event-card" data-day="<?= htmlspecialchars($day) ?>">
                        <div class="dance-event-card__image-wrap">
                            <img
                                src="<?= htmlspecialchars($card['hero_image'] ?: '/assets/dance/events/default.jpg') ?>"
                                alt="<?= htmlspecialchars($card['title']) ?>"
                                class="dance-event-card__image"
                            >

                            <div class="dance-event-card__overlay"></div>

                            <div class="dance-event-card__content">
                                <h3 class="dance-event-card__title">
                                    <?= htmlspecialchars($card['title']) ?>
                                </h3>

                                <p class="dance-event-card__meta">
                                    <?= htmlspecialchars(date('l, d M Y', strtotime($card['session_date']))) ?>
                                    <span>
                                        <?= htmlspecialchars(substr($card['start_time'], 0, 5)) ?>
                                        -
                                        <?= htmlspecialchars(substr($card['end_time'], 0, 5)) ?>
                                    </span>
                                </p>

                                <p class="dance-event-card__venue">
                                    📍 <?= htmlspecialchars($card['location_name']) ?>
                                </p>
                            </div>
                        </div>

                        <div class="dance-event-card__actions">
                            <?php if ($isMultiArtistEvent): ?>
                                <button
                                    type="button"
                                    class="dance-event-card__button dance-event-card__button--secondary js-open-dj-popup"
                                    data-artists='<?= htmlspecialchars(json_encode($eventArtists), ENT_QUOTES, "UTF-8") ?>'
                                >
                                    View artist
                                </button>
                            <?php else: ?>
                                <a
                                    href="/dance/artist/<?= htmlspecialchars($eventArtists[0]['slug'] ?? '') ?>"
                                    class="dance-event-card__button dance-event-card__button--secondary"
                                >
                                    View artist
                                </a>
                            <?php endif; ?>

                            <button type="button" class="dance-event-card__button">
                                Add to cart
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- PASS INTRO + PASS CARDS -->
    <section class="dance-pass">
        <div class="dance-pass__inner">
            <h2 class="dance-section-title">
                / <?= htmlspecialchars($passesIntro->title ?? 'All-Access pass') ?>
            </h2>

            <div class="dance-pass__intro">
                <?php
                // Split intro text into paragraphs by empty line
                $passParagraphs = preg_split("/\n\s*\n/", trim((string)($passesIntro->content ?? '')));
                ?>

                <?php foreach ($passParagraphs as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?>
                        <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="dance-pass__grid">
                <article class="dance-pass-card dance-pass-card--featured">
                    <span class="dance-pass-card__badge">Best Value</span>
                    <h3 class="dance-pass-card__title">All-Access pass</h3>
                    <p class="dance-pass-card__subtitle">Friday, Saturday<br>and Sunday</p>
                    <p class="dance-pass-card__price">€250.00</p>
                    <button type="button" class="dance-pass-card__button">BUY A PASS</button>
                    <p class="dance-pass-card__note">**Capacity limits apply. Arrive early for headliners.**</p>
                </article>

                <article class="dance-pass-card">
                    <h3 class="dance-pass-card__title">All-Access pass</h3>
                    <p class="dance-pass-card__subtitle">Friday</p>
                    <p class="dance-pass-card__price">€125.00</p>
                    <button type="button" class="dance-pass-card__button">BUY A PASS</button>
                    <p class="dance-pass-card__note">**Capacity limits apply. Arrive early for headliners.**</p>
                </article>

                <article class="dance-pass-card">
                    <h3 class="dance-pass-card__title">All-Access pass</h3>
                    <p class="dance-pass-card__subtitle">Saturday</p>
                    <p class="dance-pass-card__price">€150.00</p>
                    <button type="button" class="dance-pass-card__button">BUY A PASS</button>
                    <p class="dance-pass-card__note">**Capacity limits apply. Arrive early for headliners.**</p>
                </article>

                <article class="dance-pass-card">
                    <h3 class="dance-pass-card__title">All-Access pass</h3>
                    <p class="dance-pass-card__subtitle">Sunday</p>
                    <p class="dance-pass-card__price">€150.00</p>
                    <button type="button" class="dance-pass-card__button">BUY A PASS</button>
                    <p class="dance-pass-card__note">**Capacity limits apply. Arrive early for headliners.**</p>
                </article>
            </div>
        </div>
    </section>

</section>

<!-- POPUP FOR MULTI-DJ EVENTS -->
<div class="dance-dj-popup" id="danceDjPopup" hidden>
    <div class="dance-dj-popup__backdrop"></div>

    <div class="dance-dj-popup__dialog">
        <button type="button" class="dance-dj-popup__close" id="danceDjPopupClose">×</button>
        <h2 class="dance-dj-popup__title">Select DJ</h2>
        <div class="dance-dj-popup__grid" id="danceDjPopupGrid"></div>
    </div>
</div>

<script src="/js/dance-popup.js"></script>
<script src="/js/dance.js"></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>