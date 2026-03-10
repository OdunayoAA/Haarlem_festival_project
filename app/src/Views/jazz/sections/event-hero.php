<?php
$event = $data['event'] ?? null;

$titleText = $event['title'] ?? $page->title ?? 'Jazz Event';
$content   = $event['description'] ?? '';
//$imageUrl  = trim($event['hero_image'] ?? 'placeholder-detail.jpg');
$imageUrl = trim($event['detail_hero'] ?? 'placeholder-detail.jpg');
?>

<!--
<section class="jazz-detail-hero">
      <div class="jazz-detail-hero__bg">
            <img src="/assets/img/jazz/events/<?= htmlspecialchars($imageUrl) ?>"
                  alt="<?= htmlspecialchars($titleText) ?>">
      </div>

      <div class="jazz-detail-hero__overlay"></div>

      <div class="jazz-detail-hero__content">
            <h1><?= htmlspecialchars($titleText) ?></h1>
            <p><?= nl2br(htmlspecialchars($content)) ?></p>
      </div>
</section>
-->

<section class="jazz-detail-hero">
      <div class="jazz-detail-hero__bg">
            <img src="/assets/jazz/events/<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($titleText) ?>">
      </div>

      <div class="jazz-detail-hero__overlay"></div>

      <div class="jazz-detail-hero__content">
            <a class="jazz-detail-hero__back" href="/jazz">← Back to main</a>

            <h1><?= htmlspecialchars($titleText) ?></h1>
            <p><?= nl2br(htmlspecialchars($content)) ?></p>
      </div>
</section>