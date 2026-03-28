<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Event|null $event */


$event = $section->event ?? null;

$titleText  = $event?->title ?? $page->title ?? 'Jazz Event';
$content    = $section->content ?? ($event?->description ?? '');
$headerImage = trim((string) ($section->imageUrl ?? $section->image_url ?? ''));
$fallbackDetailImage = trim((string) ($section->detail_hero ?? ''));
$imageUrl = $headerImage !== '' ? $headerImage : $fallbackDetailImage;

if ($imageUrl === '') {
      $imageUrl = '/assets/jazz/events/default-hero.png';
} elseif (!preg_match('#^(?:/|https?://|//|data:)#i', $imageUrl)) {
      $imageUrl = '/assets/jazz/events/' . ltrim($imageUrl, '/');
}

$buttonText = $section->buttonText ?? '← Back to main';
$buttonUrl  = $section->buttonUrl ?? '/jazz';

$videoUrl = $section->videoUrl ?? ($event?->promo_video_url ?? '');

$extension = strtolower(pathinfo($videoUrl, PATHINFO_EXTENSION));
$mimeType = match ($extension) {
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'ogv', 'ogg' => 'video/ogg',
    default => 'video/mp4',
};
?>

<section class="jazz-detail-hero">
      <div class="jazz-detail-hero__bg">
            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($titleText) ?>">
      </div>

      <div class="jazz-detail-hero__overlay"></div>

      <div class="jazz-detail-hero__content-box">
            <a class="jazz-detail-hero__back" href="<?= htmlspecialchars($buttonUrl) ?>">
                  <?= htmlspecialchars($buttonText) ?>
            </a>

            <div class="jazz-detail-hero__bottom">
                  <div class="jazz-detail-hero__content">
                        <h1><?= htmlspecialchars($titleText) ?></h1>
                        <div><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $content) ?></div>
                  </div>

                  <div class="jazz-detail-video">
                        <video class="frame-highlights" controls preload="metadata">
                              <source src="<?= htmlspecialchars($videoUrl) ?>"
                                    type="<?= htmlspecialchars($mimeType) ?>">
                              Your browser does not support the video tag.
                        </video>
                  </div>
            </div>
      </div>
</section>