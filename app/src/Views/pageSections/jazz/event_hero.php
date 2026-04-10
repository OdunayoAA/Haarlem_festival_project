<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Event\Event|null $event
 */

$event = $section->event ?? null;

$titleText = trim((string) ($section->resolvedTitle ?? 'Jazz Event'));
$content = (string) ($section->resolvedContent ?? '');

$imageUrl = trim((string) ($section->detail_hero ?? ''));
$buttonText = $section->buttonText ?? 'Back to main';
$buttonUrl = trim((string) ($section->buttonUrl ?? ''));
$videoUrl = trim((string) ($section->playableVideoUrl ?? ''));
$mimeType = trim((string) ($section->videoMimeType ?? 'video/mp4'));
$hasPlayableVideo = (bool) ($section->hasPlayableVideo ?? false);
?>

<section class="jazz-detail-hero">
      <div class="jazz-detail-hero__bg">
            <?php if ($imageUrl !== ''): ?>
            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($titleText) ?>">
            <?php endif; ?>
      </div>

      <div class="jazz-detail-hero__overlay"></div>

      <div class="jazz-detail-hero__content-box">
            <?php if ($buttonUrl !== ''): ?>
            <a class="jazz-detail-hero__back" href="<?= htmlspecialchars($buttonUrl) ?>">
                  <?= htmlspecialchars($buttonText) ?>
            </a>
            <?php endif; ?>

            <div class="jazz-detail-hero__bottom">
                  <div class="jazz-detail-hero__content">
                        <h1><?= htmlspecialchars($titleText) ?></h1>

                        <div>
                              <?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content) ?>
                        </div>
                  </div>

                  <?php if ($hasPlayableVideo): ?>
                  <div class="jazz-detail-video">
                        <video class="frame-highlights" controls preload="metadata">
                              <source src="<?= htmlspecialchars($videoUrl) ?>"
                                    type="<?= htmlspecialchars($mimeType) ?>">
                              Your browser does not support the video tag.
                        </video>
                  </div>
                  <?php endif; ?>
            </div>
      </div>
</section>
