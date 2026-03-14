<?php
// sections/about_us.php
/** @var \App\Models\PageSection $section */
$eventFolder = strtolower($page->eventType); 
?>
<section class="py-4 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
          
            <?php if ($section->imageUrl): ?>
                <div class="col-md-6" style="display: flex; width: 534px; height: 616px; padding: 42px 59px; flex-direction: column; justify-content: center; align-items: center;">
                    <img src="/assets/<?= htmlspecialchars($eventFolder) ?>/<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? '') ?>"
                         class="img-fluid rounded-4 shadow">
                </div>
            <?php endif; ?>
            <div class="col-md-6">
                <h2 class="fw-bold mb-3" style="font-size: 64px;"><?= htmlspecialchars($section->title ?? '') ?></h2>
                <p class="text-muted" style="font-size: 24px;"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
        </div>
    </div>
</section>