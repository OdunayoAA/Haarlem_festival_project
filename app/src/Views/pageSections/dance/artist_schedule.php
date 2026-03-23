<?php
/** @var \App\Models\PageSection $section */
?>

<section id="event-schedule" class="dance-artist-schedule">
    <h2 class="dance-artist-section-title">
        / <?= htmlspecialchars($section->title ?? 'Event Schedule') ?>
    </h2>

    <div class="dance-artist-schedule__list">
        <?php foreach ($schedule as $item): ?>
            <?php $cardImageUrl = $item['card_image'] ?? ($item['hero_image'] ?? '/assets/dance/events/default.jpg'); ?>
            <article class="dance-artist-schedule__card">
                <img
                    src="<?= htmlspecialchars($cardImageUrl) ?>"
                    alt="<?= htmlspecialchars($item['event_title'] ?? 'Event') ?>"
                    class="dance-artist-schedule__image"
                >

                <div class="dance-artist-schedule__content">
                    <div class="dance-artist-schedule__left">
                        <p class="dance-artist-schedule__meta">
                            — <?= htmlspecialchars(date('D, d M Y', strtotime($item['session_date']))) ?>
                            • <?= htmlspecialchars(substr($item['start_time'], 0, 5)) ?>
                            - <?= htmlspecialchars(substr($item['end_time'], 0, 5)) ?>
                        </p>

                        <h3 class="dance-artist-schedule__title">
                            <?= htmlspecialchars($item['event_title']) ?>
                        </h3>

                        <?php if (!empty($item['location_address'])): ?>
                            <p class="dance-artist-schedule__address">
                                <?= htmlspecialchars($item['location_address']) ?>
                            </p>
                        <?php endif; ?>

                        <p class="dance-artist-schedule__location">
                            <span class="icon-pin"></span>
                            <?= htmlspecialchars($item['location_name'] ?? 'Venue') ?>
                        </p>
                    </div>

                    <div class="dance-artist-schedule__right">
                        <?php if (!empty($item['min_price'])): ?>
                            <p class="dance-artist-schedule__price">
                                <span class="icon-ticket"></span>
                                €<?= number_format((float)$item['min_price'], 2, ',', '.') ?>
                            </p>
                        <?php endif; ?>

                        <a href="/cart?event=<?= urlencode((string) ($item['event_id'] ?? '')) ?>" class="dance-artist-schedule__button">
                            Add to cart
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
