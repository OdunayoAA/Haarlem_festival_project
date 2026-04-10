<?php
/**
 * Yummy hero banner using shared design
 * @var \App\Models\Database\Content\PageSection $section
 */
?>
<header class="hero-section py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <?php if (!empty($section->labelText)): ?>
                <div class="hero-subtitle mb-3"><?= htmlspecialchars($section->labelText) ?></div>
                <?php endif; ?>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($section->title ?? '') ?></h1>
                <p class="lead text-muted mb-4 yummy-hero-banner-text"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
            <?php if (!empty($section->imageUrl)): ?>
                <div class="col-md-6 text-center">
                    <img src="<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? '') ?>"
                         class="hero-img img-fluid shadow">
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
