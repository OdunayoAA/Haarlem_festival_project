<?php
$images = $data['images'] ?? [];
$titleText = $section->title ?? 'Gallery';
$emptyText = $section->content ?? 'Gallery coming soon.';
$eventFolder = $viewFolder ?? 'jazz';
?>

<section class="jazz-gallery">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <?php if (empty($images)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="gallery-grid">
                  <?php foreach ($images as $img): ?>
                  <?php
                        // Support both object and array access
                        $fileName = is_object($img) ? ($img->fileName ?? '') : ($img['file_name'] ?? $img['fileName'] ?? '');
                    ?>
                  <img src="/assets/<?= htmlspecialchars($eventFolder) ?>/events/gallery/<?= htmlspecialchars($fileName) ?>" alt="Gallery image">
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>