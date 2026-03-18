<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\Image[] $images */

$images = $section->images ?? [];
$titleText = $section->title ?? 'Gallery';
$emptyText = $section->content ?? 'Gallery coming soon.';
?>

<section class="jazz-gallery">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <?php if (empty($images)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="gallery-grid">
                  <?php foreach ($images as $img): ?>
                  <img src="/assets/jazz/events/gallery/<?= htmlspecialchars($img->fileName) ?>"
                        alt="<?= htmlspecialchars($img->altText ?? 'Jazz gallery image') ?>">
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>