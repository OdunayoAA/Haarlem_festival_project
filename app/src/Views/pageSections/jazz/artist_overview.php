<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Event[] $events */

$payload = json_decode($section->content ?? '{}', true) ?: [];
$events = $section->events ?? [];
$emptyText = trim((string) ($payload['body'] ?? $section->content ?? 'Jazz events will appear here once they are added in the CMS.'));
$buttonText = $section->buttonText ?? 'Add to program';
$allFilterLabel = trim((string) ($payload['allFilterLabel'] ?? 'ALL EVENTS'));
$thursdayFilterLabel = trim((string) ($payload['thursdayFilterLabel'] ?? 'THURSDAY'));
$fridayFilterLabel = trim((string) ($payload['fridayFilterLabel'] ?? 'FRIDAY'));
$saturdayFilterLabel = trim((string) ($payload['saturdayFilterLabel'] ?? 'SATURDAY'));
$sundayFilterLabel = trim((string) ($payload['sundayFilterLabel'] ?? 'SUNDAY'));
?>

<section id="events" class="jazz-events-section">
      <div class="events-container">

            <div class="events-nav" id="eventsFilter">
                  <button class="pill pill--active" type="button" data-filter="all">
                        <span><?= htmlspecialchars($allFilterLabel) ?></span>
                  </button>
                  <button class="pill" type="button" data-filter="thu">
                        <span><?= htmlspecialchars($thursdayFilterLabel) ?></span>
                  </button>
                  <button class="pill" type="button" data-filter="fri">
                        <span><?= htmlspecialchars($fridayFilterLabel) ?></span>
                  </button>
                  <button class="pill" type="button" data-filter="sat">
                        <span><?= htmlspecialchars($saturdayFilterLabel) ?></span>
                  </button>
                  <button class="pill" type="button" data-filter="sun">
                        <span><?= htmlspecialchars($sundayFilterLabel) ?></span>
                  </button>

                  <span class="events-filter__highlight" aria-hidden="true"></span>
            </div>

            <div class="events-grid">
                  <?php if (empty($events)): ?>
                  <p class="text-light"><?= htmlspecialchars($emptyText) ?></p>
                  <?php else: ?>
                  <?php foreach ($events as $event): ?>
                  <?php
                      $imageUrl = $event->cardImageUrl ?? '';
                      $sessions = $event->sessionRows ?? [];
                      $detailHref = $event->detailUrl ?? '/jazz/' . urlencode((string) ($event->slug ?? ''));
                      $programHref = $event->programUrl ?? '/cart?event=' . urlencode((string) ($event->id ?? ''));
                      $sessionDaysAttr = $event->sessionDaysAttr ?? '';
                      $descriptionText = $event->descriptionPlain
                            ?? \App\Services\Cms\Text\CmsTextSanitizer::toPlainText((string) ($event->description ?? ''));
                  ?>

                  <article class="jazz-event-card jazz-event-card--clickable"
                        data-day="<?= htmlspecialchars($sessionDaysAttr) ?>"
                        onclick="window.location.href='<?= htmlspecialchars($detailHref) ?>'"
                        onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= htmlspecialchars($detailHref) ?>'; }"
                        tabindex="0" role="link" aria-label="View details for <?= htmlspecialchars($event->title) ?>"
                        style="background-image:url('<?= htmlspecialchars($imageUrl) ?>')">
                        <div class="jazz-event-card__overlay"></div>

                        <div class="jazz-event-card__body">
                              <h3 class="jazz-event-card__title">
                                    <?= htmlspecialchars($event->title) ?>
                              </h3>

                              <p class="jazz-event-card__desc">
                                    <?= htmlspecialchars($descriptionText) ?>
                              </p>

                              <div class="jazz-event-card__bottom">
                                    <div class="jazz-event-card__datebox">
                                          <?php foreach ($sessions as $session): ?>
                                          <div class="jazz-event-card__session">
                                                <span class="jazz-event-card__date">
                                                      <?= htmlspecialchars($session->dateLabel ?? '') ?>
                                                </span>
                                                <span class="jazz-event-card__time">
                                                      <?= htmlspecialchars($session->timeLabel ?? '') ?>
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
