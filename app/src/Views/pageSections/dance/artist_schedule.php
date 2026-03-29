<?php
/** @var \App\Models\PageSection $section */
?>

<section id="event-schedule" class="dance-artist-schedule">
    <h2 class="dance-artist-section-title">
        / <?= htmlspecialchars($section->title ?? 'Event Schedule') ?>
    </h2>

    <div class="dance-artist-schedule__list">
        <?php if ($schedule === []): ?>
            <article class="dance-artist-schedule__card">
                <div class="dance-artist-schedule__content">
                    <div class="dance-artist-schedule__left">
                        <p class="dance-artist-schedule__meta">No event schedule has been added for this artist yet.</p>
                    </div>
                </div>
            </article>
        <?php endif; ?>

        <?php foreach ($schedule as $item): ?>
            <?php $cardImageUrl = $item->heroImage !== '' ? $item->heroImage : '/assets/dance/events/default.jpg'; ?>
            <article class="dance-artist-schedule__card">
                <img
                    src="<?= htmlspecialchars($cardImageUrl) ?>"
                    alt="<?= htmlspecialchars($item->eventTitle !== '' ? $item->eventTitle : 'Event') ?>"
                    class="dance-artist-schedule__image"
                >

                <div class="dance-artist-schedule__content">
                    <div class="dance-artist-schedule__left">
                        <p class="dance-artist-schedule__meta">
                            <?= htmlspecialchars(date('D, d M Y', strtotime($item->sessionDate))) ?>
                            | <?= htmlspecialchars(substr($item->startTime, 0, 5)) ?>
                            - <?= htmlspecialchars(substr($item->endTime, 0, 5)) ?>
                        </p>

                        <h3 class="dance-artist-schedule__title">
                            <?= htmlspecialchars($item->eventTitle) ?>
                        </h3>

                        <?php if ($item->locationAddress !== ''): ?>
                            <p class="dance-artist-schedule__address">
                                <?= htmlspecialchars($item->locationAddress) ?>
                            </p>
                        <?php endif; ?>

                        <p class="dance-artist-schedule__location">
                            <span class="icon-pin"></span>
                            <?= htmlspecialchars($item->locationName !== '' ? $item->locationName : 'Venue') ?>
                        </p>
                    </div>

                    <div class="dance-artist-schedule__right">
                        <?php if ($item->minPrice !== null): ?>
                            <p class="dance-artist-schedule__price">
                                <span class="icon-ticket"></span>
                                EUR <?= number_format($item->minPrice, 2, ',', '.') ?>
                            </p>
                        <?php endif; ?>

                        <a href="/cart?event=<?= urlencode((string) $item->eventId) ?>" class="dance-artist-schedule__button">
                            Add to cart
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
