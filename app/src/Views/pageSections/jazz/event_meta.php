<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Session[] $sessions */

$sessions = $section->sessions ?? [];
$emptyText = $section->content ?? 'No session information available yet.';
$buttonText = $section->buttonText ?? 'BUY TICKETS';
$buttonUrl  = $section->buttonUrl ?? '#';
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
                        $price = (float) ($session->minPrice ?? 0);
                        $priceLabel = $price <= 0 ? 'FREE' : '€' . number_format($price, 2);

                        $location = !empty($session->hall?->name)
                            ? $session->hall->name
                            : ($session->location?->name ?? '');
                        ?>
                        <div class="jazz-event-meta__item">
                              <div class="jazz-event-meta__date">
                                    <div>
                                          <?= (new DateTime($session->sessionDate))->format('l'); ?>
                                    </div>
                                    <div>
                                          <?= (new DateTime($session->sessionDate))->format('d F Y'); ?>
                                    </div>
                              </div>

                              <div class="jazz-event-meta__time">
                                    <strong>Starts:</strong>
                                    <?= htmlspecialchars(substr($session->startTime, 0, 5)) ?><br>
                                    <strong>Ends:</strong> <?= htmlspecialchars(substr($session->endTime, 0, 5)) ?>
                              </div>

                              <div class="jazz-event-meta__price">
                                    <strong>Price:</strong>
                                    <span><?= htmlspecialchars($priceLabel) ?></span><br>

                                    <strong>Location:</strong>
                                    <?= htmlspecialchars($location) ?>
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