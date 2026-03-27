<?php /** @var \App\Models\PageSection $section */ ?>
<?php
$cards = $section->data['cards'] ?? [];
$payload = json_decode($section->content ?? '{}', true) ?: [];
$allFilterLabel = trim((string) ($payload['allFilterLabel'] ?? 'All Days'));
$fridayFilterLabel = trim((string) ($payload['fridayFilterLabel'] ?? 'Friday'));
$saturdayFilterLabel = trim((string) ($payload['saturdayFilterLabel'] ?? 'Saturday'));
$sundayFilterLabel = trim((string) ($payload['sundayFilterLabel'] ?? 'Sunday'));
$viewArtistLabel = trim((string) ($payload['viewArtistLabel'] ?? 'View artist'));
$addToCartLabel = trim((string) ($payload['addToCartLabel'] ?? 'Add to cart'));
$popupTitle = trim((string) ($payload['popupTitle'] ?? 'Select DJ'));
?>

<section id="dance-events" class="dance-program">
    <div class="dance-program__inner">
        <div class="dance-program__header">
            <h2 class="dance-section-title">
                / <?= htmlspecialchars($section->title ?? 'Program Schedule') ?>
            </h2>

            <div class="dance-program__tabs">
                <button type="button" class="dance-program__tab is-active" data-day="all"><?= htmlspecialchars($allFilterLabel) ?></button>
                <button type="button" class="dance-program__tab" data-day="friday"><?= htmlspecialchars($fridayFilterLabel) ?></button>
                <button type="button" class="dance-program__tab" data-day="saturday"><?= htmlspecialchars($saturdayFilterLabel) ?></button>
                <button type="button" class="dance-program__tab" data-day="sunday"><?= htmlspecialchars($sundayFilterLabel) ?></button>
            </div>
        </div>

        <div class="dance-program__grid">
            <?php foreach ($cards as $card): ?>
            <?php $cardImageUrl = $card['card_image'] ?? ($card['hero_image'] ?? '/assets/dance/events/default.jpg'); ?>
            <article class="dance-event-card" data-day="<?= htmlspecialchars($card['day']) ?>">
                <div class="dance-event-card__image-wrap">
                    <img
                        src="<?= htmlspecialchars($cardImageUrl) ?>"
                        alt="<?= htmlspecialchars($card['title']) ?>"
                        class="dance-event-card__image"
                    >

                    <div class="dance-event-card__overlay"></div>

                    <div class="dance-event-card__content">
                        <h3 class="dance-event-card__title"><?= htmlspecialchars($card['title']) ?></h3>

                        <p class="dance-event-card__meta">
                            <?= htmlspecialchars(date('l, d M Y', strtotime($card['session_date']))) ?>
                            <span>
                                <?= htmlspecialchars(substr($card['start_time'], 0, 5)) ?>
                                -
                                <?= htmlspecialchars(substr($card['end_time'], 0, 5)) ?>
                            </span>
                        </p>

                        <p class="dance-event-card__venue">Location: <?= htmlspecialchars($card['location_name']) ?></p>
                    </div>
                </div>

                <div class="dance-event-card__actions">
                    <?php if ($card['is_multi_artist']): ?>
                    <button
                        type="button"
                        class="dance-event-card__button dance-event-card__button--secondary js-open-dj-popup"
                        data-artists="<?= htmlspecialchars($card['artists_popup_json'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <?= htmlspecialchars($viewArtistLabel) ?>
                    </button>
                    <?php else: ?>
                    <a
                        href="/dance/artist/<?= htmlspecialchars($card['artists'][0]['slug'] ?? '') ?>"
                        class="dance-event-card__button dance-event-card__button--secondary"
                    >
                        <?= htmlspecialchars($viewArtistLabel) ?>
                    </a>
                    <?php endif; ?>

                    <a href="/cart?event=<?= urlencode((string) ($card['id'] ?? '')) ?>" class="dance-event-card__button">
                        <?= htmlspecialchars($addToCartLabel) ?>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="dance-dj-popup" id="danceDjPopup" hidden>
    <div class="dance-dj-popup__backdrop"></div>

    <div class="dance-dj-popup__dialog">
        <button type="button" class="dance-dj-popup__close" id="danceDjPopupClose">&times;</button>
        <h2 class="dance-dj-popup__title"><?= htmlspecialchars($popupTitle) ?></h2>
        <div class="dance-dj-popup__grid" id="danceDjPopupGrid"></div>
    </div>
</div>

<script src="/js/dance-program.js"></script>
