<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Content\Image[] $images
 */

$images = $section->images ?? [];
$titleText = trim((string) ($section->title ?? 'Gallery'));
$emptyText = (string) ($section->content ?? 'Gallery coming soon.');
?>

<section class="jazz-gallery">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <?php if (empty($images)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="gallery-grid">
                  <?php foreach ($images as $img): ?>
                  <?php $imageUrl = trim((string) ($img->fileName ?? '')); ?>
                  <?php $altText = trim((string) ($img->altText ?? 'Jazz gallery image')); ?>

                  <?php if ($imageUrl !== ''): ?>
                  <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($altText) ?>">
                  <?php endif; ?>
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>
