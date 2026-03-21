<?php
// Expects enriched section properties from PageService::buildGallery
/** @var \App\Models\PageSection $section */
$images = $section->images ?? ($data['images'] ?? []);
$eventFolder = $viewFolder ?? 'yummy';
?>

<section class="gallery-section py-5">
    <div class="container">
        <h2 class="gallery-title">Gallery</h2>

        <?php if (empty($images)): ?>
            <p class="text-muted">Gallery coming soon.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($images as $idx => $img): ?>
                    <?php
                        $file = $img instanceof \App\Models\Image ? $img->fileName : ($img['file_name'] ?? '');
                        $type = $img instanceof \App\Models\Image ? $img->imageType : ($img['image_type'] ?? '');
                        $modalId = 'gallery-modal-' . $idx;
                    ?>
                    <div class="col-6 col-md-4">
                        <a class="gallery-item-static rounded-3 overflow-hidden shadow-sm d-block position-relative"
                           href="#<?= htmlspecialchars($modalId); ?>">
                            <img class="img-fluid w-100 h-100 object-fit-cover"
                                 src="/assets/<?= htmlspecialchars($eventFolder); ?>/<?= htmlspecialchars($file); ?>"
                                 alt="<?= htmlspecialchars($type); ?>">
                            <?php if (!empty($type)): ?>
                                <span class="gallery-thumb-caption"><?= htmlspecialchars($type); ?></span>
                            <?php endif; ?>
                        </a>
                    </div>

                    <!-- Modal (CSS :target) -->
                    <div id="<?= htmlspecialchars($modalId); ?>" class="gallery-modal">
                        <div class="gallery-modal-dialog">
                            <a class="gallery-modal-close" href="#gallery-close" aria-label="Close">&times;</a>
                            <img src="/assets/<?= htmlspecialchars($eventFolder); ?>/<?= htmlspecialchars($file); ?>"
                                 alt="<?= htmlspecialchars($type); ?>">
                            <?php if (!empty($type)): ?>
                                <div class="gallery-modal-caption"><?= htmlspecialchars($type); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php

?>

<!-- Anchor target to close modals -->
<div id="gallery-close"></div>
