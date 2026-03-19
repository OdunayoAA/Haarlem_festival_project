<?php
$event = $data['event'] ?? null;
$detailHero = $data['detail_hero'] ?? 'placeholder-detail.jpg';

$titleText  = $event?->title ?? $page->title ?? 'Jazz Event';
$content    = $section->content ?? ($event?->description ?? '');
$imageUrl   = trim($detailHero);
$buttonText = $section->buttonText ?? '← Back to main';
$buttonUrl  = $section->buttonUrl ?? '/jazz';
?>

<section class="jazz-detail-hero">
      <div class="jazz-detail-hero__bg">
            <img src="/assets/jazz/events/<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($titleText) ?>">
      </div>

      <div class="jazz-detail-hero__overlay"></div>

      <div class="jazz-detail-hero__content">
            <a class="jazz-detail-hero__back" href="<?= htmlspecialchars($buttonUrl) ?>">
                  <?= htmlspecialchars($buttonText) ?>
            </a>

            <h1><?= htmlspecialchars($titleText) ?></h1>
            <p><?= nl2br(htmlspecialchars($content)) ?></p>
      </div>
</section>