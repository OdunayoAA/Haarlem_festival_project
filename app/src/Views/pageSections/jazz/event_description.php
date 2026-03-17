<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Event|null $event */

$event = $section->event ?? null;

$titleText = $section->title ?? 'About this performance';
$content   = $section->content ?? ($event?->description ?? '');
?>

<section class="jazz-event-description">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <div class="jazz-event-description__content">
                  <?= $content ?>
            </div>
      </div>
</section>