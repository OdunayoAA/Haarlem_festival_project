<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Event\Event[] $events
 */

$displayCards = is_array($section->displayCards) ? $section->displayCards : [];
$filterLabels = is_array($section->filterLabels) ? $section->filterLabels : [];
$emptyText = trim((string) ($section->emptyText ?? 'Jazz events will appear here once they are added in the CMS.'));
$buttonText = $section->buttonText ?? 'Add to program';
$allFilterLabel = trim((string) ($filterLabels['all'] ?? 'ALL EVENTS'));
$thursdayFilterLabel = trim((string) ($filterLabels['thu'] ?? 'THURSDAY'));
$fridayFilterLabel = trim((string) ($filterLabels['fri'] ?? 'FRIDAY'));
$saturdayFilterLabel = trim((string) ($filterLabels['sat'] ?? 'SATURDAY'));
$sundayFilterLabel = trim((string) ($filterLabels['sun'] ?? 'SUNDAY'));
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
                                                      <?php if (empty($displayCards)): ?>
                  <p class="text-light"><?= htmlspecialchars($emptyText) ?></p>
                  <?php else: ?>
                                                      <?php foreach ($displayCards as $card): ?>
                  <?php
                                                            $title = $card->title ?? '';
                                                            $sessions = $card->sessions ?? [];
                                                            $detailHref = $card->detailHref ?? '';
                                                            $programHref = $card->programHref ?? '';
                                                            $sessionDaysAttr = $card->sessionDaysAttr ?? '';
                                                            $descriptionText = $card->descriptionText ?? '';
                                                            $backgroundImageUrl = trim((string) ($card->backgroundImageUrl ?? ''));
                                                            $backgroundStyle = $backgroundImageUrl !== ''
                                                                  ? "background-image:url('" . htmlspecialchars($backgroundImageUrl, ENT_QUOTES) . "')"
                                                                  : '';
                    ?>

                  <article class="jazz-event-card jazz-event-card--clickable"
                        data-day="<?= htmlspecialchars($sessionDaysAttr) ?>"
                        onclick="window.location.href='<?= htmlspecialchars($detailHref) ?>'"
                        onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= htmlspecialchars($detailHref) ?>'; }"
                        tabindex="0" role="link" aria-label="View details for <?= htmlspecialchars($title) ?>"
                        <?= $backgroundStyle !== '' ? 'style="' . $backgroundStyle . '"' : '' ?>>
                        <div class="jazz-event-card__overlay"></div>

                        <div class="jazz-event-card__body">
                              <h3 class="jazz-event-card__title">
                                    <?= htmlspecialchars($title) ?>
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
                                          onclick="event.stopPropagation();"
                                          onkeydown="event.stopPropagation();">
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
