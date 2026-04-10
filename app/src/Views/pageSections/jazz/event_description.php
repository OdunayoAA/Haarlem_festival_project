<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Event\Event|null $event
 */

$event = $section->event ?? null;

$titleText = $section->title ?? 'About this performance';

$content = $section->content !== null && trim((string) $section->content) !== ''
    ? (string) $section->content
    : (string) ($event?->description ?? '');
?>

<section class="jazz-event-description">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <div class="jazz-event-description__content">
                  <?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($content) ?>
            </div>
      </div>
</section>
