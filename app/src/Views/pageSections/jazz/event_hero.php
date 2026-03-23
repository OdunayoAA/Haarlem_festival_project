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
                        <!--
                <iframe class="frame-highlights"
                    src="<?= htmlspecialchars($videoUrl) ?>?autoplay=1&mute=1&modestbranding=1&controls=1&rel=0&showinfo=0&loop=1&rel=0&playsinline=1"
                    allow="autoplay; encrypted-media; picture-in-picture"
                    allowfullscreen>
                </iframe>
                -->
                  </div>
            </div>
      </div>
</section>