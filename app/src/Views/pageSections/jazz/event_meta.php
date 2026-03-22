<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Session[] $sessions */

$sessions = $section->sessions ?? [];
$emptyText = $section->content ?? 'No session information available yet.';
$buttonText = $section->buttonText ?? 'BUY TICKETS';
$buttonUrl  = $section->buttonUrl ?: '/program/add/' . urlencode((string) ($section->event->id ?? ''));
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
                                    <div>
                                          <?= htmlspecialchars($session->dayLabel ?? '') ?>
                                    </div>
                                    <div>
                                          <?= htmlspecialchars($session->dateLabel ?? '') ?>
                                    </div>
                              </div>

                              <div class="jazz-event-meta__time">
                                    <strong>Starts:</strong>
                                    <?= htmlspecialchars($session->startTimeLabel ?? '') ?><br>
                                    <strong>Ends:</strong> <?= htmlspecialchars($session->endTimeLabel ?? '') ?>
                              </div>

                              <div class="jazz-event-meta__price">
                                    <strong>Price:</strong>
                                    <span><?= htmlspecialchars($session->priceLabel ?? 'FREE') ?></span><br>

                                    <strong>Location:</strong>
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
