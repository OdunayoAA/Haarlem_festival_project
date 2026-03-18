<?php
/** @var \App\Models\PageSection $section */

$titleText = $section->title ?? 'The Jazz Experience';
$content   = $section->content ?? '';
$imageUrl  = $section->imageUrl ?? 'taste-of-true-jazz.jpg';
$labelText = $section->labelText ?? '';
$subtitle  = $section->subtitle ?? '';
?>

<section id="about" class="jazz-about">
      <div class="jazz-about__inner">
            <div class="jazz-about__media">
                  <div class="jazz-about__image-wrap">
                        <img class="jazz-about__image" src="/assets/jazz/<?= htmlspecialchars($imageUrl) ?>"
                              alt="<?= htmlspecialchars($titleText) ?>">

                        <?php if ($labelText || $subtitle): ?>
                        <div class="jazz-about__image-card">
                              <?php if ($subtitle): ?>
                              <strong class="jazz-about__image-title"><?= htmlspecialchars($subtitle) ?></strong>
                              <?php endif; ?>

                              <?php if ($labelText): ?>
                              <small class="jazz-about__image-label"><?= htmlspecialchars($labelText) ?></small>
                              <?php endif; ?>
                        </div>
                        <?php endif; ?>
                  </div>
            </div>

            <div class="jazz-about__content">
                  <span class="jazz-about__label">About</span>
                  <h2 class="jazz-about__title"><?= nl2br(htmlspecialchars($titleText)) ?></h2>

                  <div class="jazz-about__text">
                        <p><?= nl2br(htmlspecialchars($content)) ?></p>
                  </div>
            </div>
      </div>
</section>