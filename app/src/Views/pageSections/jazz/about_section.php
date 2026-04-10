<?php
/** @var \App\Models\Database\Content\PageSection $section */

$titleText  = trim((string) ($section->title ?? ''));
$content    = (string) ($section->content ?? '');
$imageUrl   = trim((string) ($section->imageUrl ?? ''));
$labelText  = trim((string) ($section->labelText ?? ''));
$subtitle   = trim((string) ($section->subtitle ?? ''));
$aboutLabel = trim((string) ($section->buttonText ?? ''));
?>

<section id="about" class="jazz-about">
      <div class="jazz-about__inner">
            <div class="jazz-about__media">
                  <div class="jazz-about__image-wrap">
                        <?php if ($imageUrl !== ''): ?>
                        <img class="jazz-about__image" src="<?= htmlspecialchars($imageUrl) ?>"
                              alt="<?= htmlspecialchars($titleText) ?>">
                        <?php endif; ?>

                        <?php if ($labelText || $subtitle): ?>
                        <div class="jazz-about__image-card">
                              <?php if ($subtitle): ?>
                              <strong class="jazz-about__image-title">
                                    <?= htmlspecialchars($subtitle) ?>
                              </strong>
                              <?php endif; ?>

                              <?php if ($labelText): ?>
                              <small class="jazz-about__image-label">
                                    <?= htmlspecialchars($labelText) ?>
                              </small>
                              <?php endif; ?>
                        </div>
                        <?php endif; ?>
                  </div>
            </div>

            <div class="jazz-about__content">
                  <span class="jazz-about__label">
                        <?= htmlspecialchars($aboutLabel) ?>
                  </span>

                  <h2 class="jazz-about__title">
                        <?= htmlspecialchars($titleText) ?>
                  </h2>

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
