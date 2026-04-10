<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Event\Session[] $sessions
 */

$labels = is_array($section->labels) ? $section->labels : [];
$sessions = is_array($section->displaySessions) ? $section->displaySessions : [];
$emptyText = trim((string) ($section->emptyText ?? 'No session information available yet.'));

$buttonText = $section->buttonText ?? 'BUY TICKETS';
$buttonUrl = trim((string) ($section->buttonUrl ?? ''));

$startsLabel = trim((string) ($labels['starts'] ?? 'Starts:'));
$endsLabel = trim((string) ($labels['ends'] ?? 'Ends:'));
$priceLabel = trim((string) ($labels['price'] ?? 'Price:'));
$locationLabel = trim((string) ($labels['location'] ?? 'Location:'));
?>

<section class="jazz-event-meta">
      <div class="container">
            <?php if (empty($sessions)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="jazz-event-meta__grid">
                  <div class="jazz-event-meta__sessions">
                        <?php foreach ($sessions as $session): ?>
                        <?php
                        $dayLabel = $session->dayLabel ?? '';
                        $dateLabel = $session->dateLabel ?? '';
                        $startTimeLabel = $session->startTimeLabel ?? '';
                        $endTimeLabel = $session->endTimeLabel ?? '';
                        $sessionPriceLabel = $session->priceLabel ?? 'FREE';
                        $locationText = $session->locationLabel ?? '';
                        ?>

                        <div class="jazz-event-meta__item">
                              <div class="jazz-event-meta__date">
                                    <div><?= htmlspecialchars($dayLabel) ?></div>
                                    <div><?= htmlspecialchars($dateLabel) ?></div>
                              </div>

                              <div class="jazz-event-meta__time">
                                    <strong><?= htmlspecialchars($startsLabel) ?></strong>
                                    <?= htmlspecialchars($startTimeLabel) ?><br>

                                    <strong><?= htmlspecialchars($endsLabel) ?></strong>
                                    <?= htmlspecialchars($endTimeLabel) ?>
                              </div>

                              <div class="jazz-event-meta__price">
                                    <strong><?= htmlspecialchars($priceLabel) ?></strong>
                                    <span><?= htmlspecialchars($sessionPriceLabel) ?></span><br>

                                    <strong><?= htmlspecialchars($locationLabel) ?></strong>
                                    <?= htmlspecialchars($locationText) ?>
                              </div>
                        </div>
                        <?php endforeach; ?>
                  </div>

                  <div class="jazz-event-meta__cta">
                        <?php if ($buttonUrl !== ''): ?>
                        <a class="button button-primary" href="<?= htmlspecialchars($buttonUrl) ?>">
                              <?= htmlspecialchars($buttonText) ?>
                        </a>
                        <?php endif; ?>
                  </div>
            </div>
            <?php endif; ?>
      </div>
</section>
