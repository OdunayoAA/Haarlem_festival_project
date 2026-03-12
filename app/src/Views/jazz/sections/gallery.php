<?php
$images = $data['images'] ?? [];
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
                  <?php
                        $fileName = $img['file_name'] ?? '';
                    ?>
                  <img src="/assets/jazz/events/gallery/<?= htmlspecialchars($fileName) ?>" alt="Jazz gallery image">
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>