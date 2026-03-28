<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Session[] $sessions */

$payload = json_decode($section->content ?? '{}', true) ?: [];
$sessions = $section->sessions ?? [];
$emptyText = trim((string) ($payload['body'] ?? $section->content ?? 'No session information available yet.'));
$buttonText = $section->buttonText ?? 'BUY TICKETS';
$eventId = (int) ($section->event->id ?? 0);
$buttonUrl = $section->buttonUrl !== null && trim($section->buttonUrl) !== ''
    ? $section->buttonUrl
    : ($eventId > 0 ? '/cart?event=' . urlencode((string) $eventId) : '/cart');
$startsLabel = trim((string) ($payload['startsLabel'] ?? 'Starts:'));
$endsLabel = trim((string) ($payload['endsLabel'] ?? 'Ends:'));
$priceLabel = trim((string) ($payload['priceLabel'] ?? 'Price:'));
$locationLabel = trim((string) ($payload['locationLabel'] ?? 'Location:'));
?>

<section class="jazz-event-meta">
    <div class="container">
        <?php if (empty($sessions)): ?>
        <p><?= htmlspecialchars($emptyText) ?></p>
        <?php else: ?>
        <div class="jazz-event-meta__grid">
            <div class="jazz-event-meta__sessions">
                <?php foreach ($sessions as $session): ?>
                <div class="jazz-event-meta__item">
                    <div class="jazz-event-meta__date">
                        <div><?= htmlspecialchars($session->dayLabel ?? '') ?></div>
                        <div><?= htmlspecialchars($session->dateLabel ?? '') ?></div>
                    </div>

                    <div class="jazz-event-meta__time">
                        <strong><?= htmlspecialchars($startsLabel) ?></strong>
                        <?= htmlspecialchars($session->startTimeLabel ?? '') ?><br>
                        <strong><?= htmlspecialchars($endsLabel) ?></strong> <?= htmlspecialchars($session->endTimeLabel ?? '') ?>
                    </div>

                    <div class="jazz-event-meta__price">
                        <strong><?= htmlspecialchars($priceLabel) ?></strong>
                        <span><?= htmlspecialchars($session->priceLabel ?? 'FREE') ?></span><br>
                        <strong><?= htmlspecialchars($locationLabel) ?></strong>
                        <?= htmlspecialchars($session->locationLabel ?? '') ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="jazz-event-meta__cta">
                <a class="button button-primary" href="<?= htmlspecialchars($buttonUrl) ?>">
                    <?= htmlspecialchars($buttonText) ?>
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
