<?php
/**
 * Views/partials/sections/hero_banner.php  â† shared, used by landing pages (page_sections data)
 * @var \App\Models\Database\Content\PageSection $section
 */
$eventFolder = strtolower($page->eventType); 
?>
<header class="hero-section py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3">Haarlem Festival</div>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($section->title ?? '') ?></h1>
                <p class="lead text-muted mb-4" style="font-size: 24px;"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
            <?php if ($section->imageUrl): ?>
                <div class="col-md-6 text-center">
                    <img src="/assets/<?= htmlspecialchars($eventFolder) ?>/<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? '') ?>"
                         class="hero-img img-fluid shadow">
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
