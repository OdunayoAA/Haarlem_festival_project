<?php
$passes = $data['passes'] ?? [];
$titleText = $section->title ?? '/ All-Access pass';
$introText = $section->content ?? '';
$emptyText = $section->subtitle ?? 'Passes will appear here once they are added in the CMS.';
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
                        // Handle both Image objects and strings
                        $passImage = $pass['image_url'] ?? null;
                        $image = '';
                        if ($passImage instanceof \App\Models\Image) {
                            $image = $passImage->fileName;
                        } elseif (is_string($passImage)) {
                            $image = trim($passImage);
                        } else {
                            $image = 'pass-placeholder.jpg';
                        }
                        $imageUrl = '/assets/jazz/passes/' . $image;

                        $title = $pass['title'] ?? 'Pass';
                        $subtitle = $pass['subtitle'] ?? null;
                        $price = isset($pass['price'])
                            ? '€' . number_format((float)$pass['price'], 2)
                            : 'Coming soon';
                        $badge = $pass['badge_text'] ?? null;
                        $disclaimer = $pass['disclaimer'] ?? null;
                        $buttonText = $pass['button_text'] ?? 'BUY A PASS';
                        $buttonUrl = $pass['button_url'] ?? '#';
                    ?>
                  <article class="pass-card" style="background-image: url('<?= htmlspecialchars($imageUrl) ?>');">
                        <div class="pass-card__overlay"></div>
                        <div class="pass-card__ticket"></div>

                        <?php if (!empty($badge)): ?>
                        <div class="pass-card__best"><?= htmlspecialchars($badge) ?></div>
                        <?php endif; ?>

                        <div class="pass-card__content">
                              <h3 class="pass-card__title">
                                    <?= htmlspecialchars($title) ?>
                                    <?php if (!empty($subtitle)): ?>
                                    <br><?= htmlspecialchars($subtitle) ?>
                                    <?php endif; ?>
                              </h3>

                              <div class="pass-card__price"><?= htmlspecialchars($price) ?></div>

                              <a class="pass-card__btn" href="<?= htmlspecialchars($buttonUrl) ?>">
                                    <?= htmlspecialchars($buttonText) ?>
                              </a>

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