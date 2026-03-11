<?php
$events = $data['events'] ?? [];
$emptyText = $section->content ?? 'Jazz events will appear here once they are added in the CMS.';
$buttonText = $section->buttonText ?? 'Add to program';
?>

<section id="events" class="jazz-events-section">
      <div class="events-container">

            <div class="events-nav" id="eventsFilter">
                  <button class="pill pill--active" type="button" data-filter="all">
                        <span>ALL EVENTS</span>
                  </button>
                  <button class="pill" type="button" data-filter="thu">
                        <span>THURSDAY</span>
                  </button>
                  <button class="pill" type="button" data-filter="fri">
                        <span>FRIDAY</span>
                  </button>
                  <button class="pill" type="button" data-filter="sat">
                        <span>SATURDAY</span>
                  </button>
                  <button class="pill" type="button" data-filter="sun">
                        <span>SUNDAY</span>
                  </button>

                  <span class="events-filter__highlight" aria-hidden="true"></span>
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

                        $sessionDays = [];

                        foreach ($sessions as $session) {
                              $sessionDate = new DateTime((string)$session['session_date']);
                              $sessionDays[] = strtolower($sessionDate->format('D')); // thu, fri, sat, sun
                        }

                        $sessionDays = array_unique($sessionDays);
                        $sessionDaysAttr = implode(' ', $sessionDays);
                    ?>

                  <article class="jazz-event-card jazz-event-card--clickable"
                        data-day="<?= htmlspecialchars($sessionDaysAttr) ?>"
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
                                          <?php $date = new DateTime((string)$session['session_date']); ?>
                                          <div class="jazz-event-card__session">
                                                <span class="jazz-event-card__date">
                                                      <?= strtoupper($date->format('D d M')) ?>
                                                </span>
                                                <span class="jazz-event-card__time">
                                                      <?= htmlspecialchars(substr((string)$session['start_time'], 0, 5)) ?>
                                                      -
                                                      <?= htmlspecialchars(substr((string)$session['end_time'], 0, 5)) ?>
                                                </span>
                                          </div>
                                          <?php endforeach; ?>
                                    </div>

                                    <a class="jazz-event-card__btn" href="<?= htmlspecialchars($programHref) ?>"
                                          onclick="event.stopPropagation();">
                                          <?= htmlspecialchars($buttonText) ?>
                                    </a>
                              </div>
                        </div>
                  </article>
                  <?php endforeach; ?>
                  <?php endif; ?>
            </div>
      </div>
</section>