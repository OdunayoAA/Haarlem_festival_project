<?php
$images = $data['images'] ?? [];
?>
<!--
<section class="jazz-gallery">
      <div class="container">
            <h2><?= htmlspecialchars($section->title ?? 'Gallery') ?></h2>

            <?php if (empty($images)): ?>
            <p>Gallery coming soon.</p>
            <?php else: ?>
            <div class="gallery-grid">
                  <?php foreach ($images as $img): ?>
                  <img src="/assets/img/jazz/gallery/<?= htmlspecialchars($img['file_name']) ?>"
                        alt="<?= htmlspecialchars($img['image_type']) ?>">
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>
                  -->

<section class="jazz-gallery">
      <div class="container">
            <h2><?= htmlspecialchars($section->title ?? 'Gallery') ?></h2>

            <?php if (empty($images)): ?>
            <p>Gallery coming soon.</p>
            <?php else: ?>
            <div class="gallery-grid">
                  <?php foreach ($images as $img): ?>
                  <img src="/assets/jazz/events/gallery/<?= htmlspecialchars($img['file_name']) ?>"
                        alt="<?= htmlspecialchars($img['image_type']) ?>">
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>