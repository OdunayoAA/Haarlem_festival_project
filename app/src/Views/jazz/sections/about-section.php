<?php
$titleText = $section->title ?? 'The Jazz Experience';
$content   = $section->content ?? '';
$imageUrl  = $section->imageUrl ?? 'taste-of-true-jazz.jpg';
$labelText = $section->labelText ?? '';
$subtitle  = $section->subtitle ?? '';
?>

<section id="about" class="about-section">
      <div class="about-container">
            <div class="about__media">
                  <div class="taste-card">
                        <img class="taste-card__img" src="/assets/jazz/<?= htmlspecialchars($imageUrl) ?>"
                              alt="<?= htmlspecialchars($titleText) ?>">

                        <?php if ($labelText || $subtitle): ?>
                        <div class="card__label">
                              <?php if ($labelText): ?>
                              <small><?= htmlspecialchars($labelText) ?></small>
                              <?php endif; ?>

                              <?php if ($subtitle): ?>
                              <strong><?= htmlspecialchars($subtitle) ?></strong>
                              <?php endif; ?>
                        </div>
                        <?php endif; ?>
                  </div>
            </div>

            <div class="about__text">
                  <div class="section-title">
                        <h2><?= nl2br(htmlspecialchars($titleText)) ?></h2>
                  </div>

                  <p><?= nl2br(htmlspecialchars($content)) ?></p>
            </div>
      </div>
</section>