<?php
// Expects $data['images'] with file_name, image_type
$images = $data['images'] ?? [];
?>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold mb-4">Gallery</h2>

        <?php if (empty($images)): ?>
            <p class="text-muted">Gallery coming soon.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($images as $img): ?>
                    <div class="col-6 col-md-3">
                        <img class="img-fluid rounded-4 shadow-sm" src="/assets/yummy/<?php echo htmlspecialchars($img['file_name']); ?>" alt="<?php echo htmlspecialchars($img['image_type']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
