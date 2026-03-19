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
                            // Handle Session objects - properties are camelCase
                            $price = 0;  // Session object doesn't have price, will be fetched separately
                            $priceLabel = 'Contact';
                            $location = 'TBA';
                            
                            // If it's a Session object (with public properties)
                            if (is_object($session)) {
                                // Session objects don't have location/hall info, only basic session data
                                // Price would need to be fetched from TicketService
                            } else {
                                // If it's an array (from old code)
                                $price = (float)($session['min_price'] ?? 0);
                                $priceLabel = $price <= 0 ? 'FREE' : '€' . number_format($price, 2);
                                $location = !empty($session['hall_name'])
                                    ? $session['hall_name']
                                    : ($session['location_name'] ?? '');
                            }
                        ?>
                        <div class="jazz-event-meta__item">
                              <div class="jazz-event-meta__date">
                                    <?php if (is_object($session)): ?>
                                        <?= (new DateTime($session->sessionDate))->format('l d F Y'); ?>
                                    <?php else: ?>
                                        <?= (new DateTime((string)$session['session_date']))->format('l d F Y'); ?>
                                    <?php endif; ?>
                              </div>

                              <div class="jazz-event-meta__time">
                                    <?php if (is_object($session)): ?>
                                        <strong>Starts:</strong> <?= htmlspecialchars($session->startTime) ?><br>
                                        <strong>Ends:</strong> <?= htmlspecialchars($session->endTime) ?>
                                    <?php else: ?>
                                        <strong>Starts:</strong> <?= htmlspecialchars((string)$session['start_time']) ?><br>
                                        <strong>Ends:</strong> <?= htmlspecialchars((string)$session['end_time']) ?>
                                    <?php endif; ?>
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