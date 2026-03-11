<?php
$events = $data['events'] ?? [];
$emptyText = $section->content ?? 'Jazz events will appear here once they are added in the CMS.';
$buttonText = $section->buttonText ?? 'Add to program';
?>

<section id="events" class="jazz-events-section">
      <div class="events-container">
            <div class="events-nav">
                  <a class="pill pill--active" href="#all">ALL EVENTS</a>
                  <a class="pill" href="#thu">THURSDAY</a>
                  <a class="pill" href="#fri">FRIDAY</a>
                  <a class="pill" href="#sat">SATURDAY</a>
                  <a class="pill" href="#sun">SUNDAY</a>
            </div>

            <div class="events-grid">
                  <?php if (empty($events)): ?>
                  <p class="text-light"><?= htmlspecialchars($emptyText) ?></p>
                  <?php else: ?>
                  <?php foreach ($events as $event): ?>
                  <?php
                        $image = trim($event['card_image'] ?? 'placeholder.jpg');
                        $imageUrl = '/assets/jazz/events/' . $image;

                        $price = isset($event['min_price']) && (float)$event['min_price'] > 0
                            ? '€' . number_format((float)$event['min_price'], 2)
                            : 'FREE';

                        $sessions = $event['sessions'] ?? [];

                        $detailHref  = '/jazz/' . urlencode($event['slug'] ?? '');
                        $programHref = '/program/add/' . urlencode($event['id'] ?? '');
                    ?>

                  <article class="jazz-event-card jazz-event-card--clickable"
                        onclick="window.location.href='<?= htmlspecialchars($detailHref) ?>'"
                        onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= htmlspecialchars($detailHref) ?>'; }"
                        tabindex="0" role="link"
                        aria-label="View details for <?= htmlspecialchars($event['title'] ?? '') ?>"
                        style="background-image:url('<?= htmlspecialchars($imageUrl) ?>')">

                        <div class="jazz-event-card__overlay"></div>

                        <div class="jazz-event-card__body">
                              <h3 class="jazz-event-card__title">
                                    <?= htmlspecialchars($event['title'] ?? '') ?>
                              </h3>

                              <p class="jazz-event-card__desc">
                                    <?= htmlspecialchars($event['description'] ?? '') ?>
                              </p>

                              <div class="jazz-event-card__bottom">
                                    <div class="jazz-event-card__datebox">
                                          <?php foreach ($sessions as $session): ?>
                                          <div class="jazz-event-card__session">
                                                <span class="jazz-event-card__date">
                                                      <?= htmlspecialchars((string)$session['session_date']) ?>
                                                </span>
                                                <span class="jazz-event-card__time">
                                                      <?= htmlspecialchars((string)$session['start_time']) ?>
                                                      -
                                                      <?= htmlspecialchars((string)$session['end_time']) ?>
                                                </span>
                                          </div>
                                          <?php endforeach; ?>
                                    </div>

                                    <a class="jazz-event-card__btn" href="<?= htmlspecialchars($programHref) ?>"
                                          onclick="event.stopPropagation();">
                                          <?= htmlspecialchars($buttonText) ?>
                                    </a>
                              </div>

                              <div class="jazz-event-card__price">
                                    <?= htmlspecialchars($price) ?>
                              </div>
                        </div>
                  </article>
                  <?php endforeach; ?>
                  <?php endif; ?>
            </div>
      </div>
</section>