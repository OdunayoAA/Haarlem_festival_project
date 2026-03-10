<?php
$sessions = $data['sessions'] ?? [];
?>

<!--
<section class="jazz-event-meta">
      <div class="container">
            <h2><?= htmlspecialchars($section->title ?? 'Event Details') ?></h2>

            <?php if (empty($sessions)): ?>
            <p>No session information available yet.</p>
            <?php else: ?>
            <?php foreach ($sessions as $session): ?>
            <div class="event-meta-card">
                  <div><strong>Date:</strong> <?= htmlspecialchars((string)$session['session_date']) ?></div>
                  <div><strong>Time:</strong> <?= htmlspecialchars((string)$session['start_time']) ?> -
                        <?= htmlspecialchars((string)$session['end_time']) ?></div>
                  <div><strong>Location:</strong> <?= htmlspecialchars((string)$session['location_name']) ?></div>
                  <?php if (!empty($session['hall_name'])): ?>
                  <div><strong>Hall:</strong> <?= htmlspecialchars((string)$session['hall_name']) ?></div>
                  <?php endif; ?>
                  <div><strong>Price from:</strong> €<?= number_format((float)($session['min_price'] ?? 0), 2) ?></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
      </div>
</section>
-->

<?php
$sessions = $data['sessions'] ?? [];
$buttonText = $section->buttonText ?? 'BUY TICKETS';
$buttonUrl  = $section->buttonUrl ?? '#';
?>

<section class="jazz-event-meta">
      <div class="container">
            <?php if (empty($sessions)): ?>
            <p>No session information available yet.</p>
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
                                    <?= htmlspecialchars((string)$session['session_date']) ?>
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