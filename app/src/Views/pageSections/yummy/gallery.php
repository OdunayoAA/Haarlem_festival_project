<?php
// Expects enriched section properties from PageService::buildGallery
/** @var \App\Models\PageSection $section */
$images = $section->images ?? ($data['images'] ?? []);
$eventFolder = $viewFolder ?? 'yummy';
?>

<section class="gallery-section py-5">
    <div class="container">
        <div class="section-header-container">
            <h2 class="gallery-heading">Gallery</h2>
        </div>

        <?php if (empty($images)): ?>
            <p class="text-muted mb-0">Gallery coming soon.</p>
        <?php else: ?>
            <div class="gallery-container">
                <?php foreach ($images as $img): ?>
                    <?php
                        $file = $img instanceof \App\Models\Image ? $img->fileName : ($img['file_name'] ?? '');
                        $type = $img instanceof \App\Models\Image ? $img->imageType : ($img['image_type'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <img
                            src="/assets/<?= htmlspecialchars($eventFolder); ?>/<?= htmlspecialchars($file); ?>"
                            alt="<?= htmlspecialchars($type); ?>">
                        <?php if (!empty($type)): ?>
                            <span class="gallery-label"><?= htmlspecialchars($type); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
