<?php
/** @var \App\Models\PageSection $section */

$titleText = $section->title ?? 'The Jazz Experience';
$content = $section->content ?? '';
$imageUrl = $section->imageUrl ?? '/assets/jazz/jazz_about.png';
$labelText = $section->labelText ?? '';
$subtitle = $section->subtitle ?? '';
$aboutLabel = $section->buttonText ?? 'About';
?>

<section id="about" class="jazz-about">
      <div class="jazz-about__inner">
            <div class="jazz-about__media">
                  <div class="jazz-about__image-wrap">
                        <img class="jazz-about__image" src="<?= htmlspecialchars($imageUrl) ?>"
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
                  <span class="jazz-about__label"><?= htmlspecialchars($aboutLabel) ?></span>
                  <h2 class="jazz-about__title"><?= htmlspecialchars($titleText) ?></h2>

                  <div class="jazz-about__text">
                        <?php foreach (preg_split("/\n\s*\n/", trim((string) $content)) as $paragraph): ?>
                        <?php if (trim($paragraph) !== ''): ?>
                        <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                        <?php endif; ?>
                        <?php endforeach; ?>
                  </div>
            </div>
      </div>
</section>
