<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Commerce\FestivalPass[] $passes
 */

$passes = $section->passes ?? [];

$titleText = $section->title ?? '/ All-Access pass';
$introText = $section->content ?? '';
$emptyText = $section->subtitle ?? 'Passes will appear here once they are added in the CMS.';

$eventId = (int) ($section->eventId ?? 0);
$returnTo = $eventId > 0 ? '/cart?event=' . $eventId : '/cart';
?>

<section class="jazz-section jazz-pass">
      <div class="container-about-passes">
            <div class="pass-header">
                  <img class="pass-header__icon" src="/assets/jazz/microphone.png" alt="Microphone">

                  <div class="pass-header__text">
                        <h2><?= htmlspecialchars($titleText) ?></h2>
                        <p><?= nl2br(htmlspecialchars($introText)) ?></p>
                  </div>
            </div>
      </div>

      <div class="container-all-access-passes">
            <div class="pass-grid">
                  <?php if (empty($passes)): ?>
                  <p class="text-light"><?= htmlspecialchars($emptyText) ?></p>
                  <?php else: ?>
                  <?php foreach ($passes as $pass): ?>
                  <?php
                    $imageUrl = trim((string) ($pass->imageUrl ?? ''));
                    $passTitle = trim((string) ($pass->title ?? ''));
                    $title = $passTitle !== '' ? $passTitle : 'Pass';
                    $subtitle = $pass->subtitle;
                    $price = (string) ($pass->displayPrice ?? 'EUR 0.00');
                    $badge = $pass->badgeText;
                    $disclaimer = $pass->disclaimer;
                    $buttonText = $pass->buttonText ?? 'BUY A PASS';
                    ?>

                  <article class="pass-card">
                        <?php if ($imageUrl !== ''): ?>
                        <img class="pass-card__image" src="<?= htmlspecialchars($imageUrl) ?>"
                              alt="<?= htmlspecialchars($title) ?>">
                        <?php endif; ?>

                        <div class="pass-card__overlay"></div>
                        <div class="pass-card__ticket"></div>

                        <?php if (!empty($badge)): ?>
                        <div class="pass-card__best">
                              <?= htmlspecialchars($badge) ?>
                        </div>
                        <?php endif; ?>

                        <div class="pass-card__content">
                              <h3 class="pass-card__title">
                                    <?= htmlspecialchars($title) ?>

                                    <?php if (!empty($subtitle)): ?>
                                    <br><?= htmlspecialchars($subtitle) ?>
                                    <?php endif; ?>
                              </h3>

                              <div class="pass-card__price">
                                    <?= htmlspecialchars($price) ?>
                              </div>

                              <form method="post" action="/cart/passes/add">
                                    <input type="hidden" name="csrf"
                                          value="<?= htmlspecialchars(\App\Framework\Csrf::token()) ?>">
                                    <input type="hidden" name="festival_pass_id" value="<?= (int) ($pass->id ?? 0) ?>">
                                    <input type="hidden" name="event_id" value="<?= $eventId ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">

                                    <button type="submit" class="pass-card__btn">
                                          <?= htmlspecialchars($buttonText) ?>
                                    </button>
                              </form>

                              <?php if (!empty($disclaimer)): ?>
                              <div class="pass-card__capacity">
                                    <?= htmlspecialchars($disclaimer) ?>
                              </div>
                              <?php endif; ?>
                        </div>
                  </article>
                  <?php endforeach; ?>
                  <?php endif; ?>
            </div>
      </div>
</section>
