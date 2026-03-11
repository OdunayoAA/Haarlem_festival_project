<?php
$sessions = $data['sessions'] ?? [];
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
                            $price = (float)($session['min_price'] ?? 0);
                            $priceLabel = $price <= 0 ? 'FREE' : '€' . number_format($price, 2);
                            $location = !empty($session['hall_name'])
                                ? $session['hall_name']
                                : ($session['location_name'] ?? '');
                        ?>
                        <div class="jazz-event-meta__item">
                              <div class="jazz-event-meta__date">
                                    <?= (new DateTime((string)$session['session_date']))->format('l d F Y'); ?>
                              </div>

                              <div class="jazz-event-meta__time">
                                    <strong>Starts:</strong> <?= htmlspecialchars((string)$session['start_time']) ?><br>
                                    <strong>Ends:</strong> <?= htmlspecialchars((string)$session['end_time']) ?>
                              </div>

                              <div class="jazz-event-meta__price">
                                    <strong>Price:</strong> <?= htmlspecialchars($priceLabel) ?><br>
                                    <strong>Location:</strong> <?= htmlspecialchars($location) ?>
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