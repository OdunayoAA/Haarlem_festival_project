<?php
require __DIR__ . '/../helpers.php';

/* ------------------------------------------------------------------
   PARTIAL: hero_banner.php
   Used by: History landing page AND detail pages
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

// Decode extra JSON — only present on landing page hero
$extra = history_decode_content($section->content ?? '');

// Detect if this is a detail page hero or landing page hero
$isDetailHero = empty($extra) && !empty($section->imageUrl);

// Background image
$heroBg = '';
if (!empty($data['image']) && $data['image'] instanceof \App\Models\Image) {
    $heroBg = $asset_base . htmlspecialchars($data['image']->fileName);
} elseif (!empty($section->imageUrl)) {
    $heroBg = $asset_base . htmlspecialchars($section->imageUrl);
}

// Landing page specific
$titleLine1    = $extra['title_line1']    ?? '';
$titleLine2    = $extra['title_line2']    ?? '';
$sphereImage   = $extra['sphere_image']   ?? '';
$sphereCaption = $extra['sphere_caption'] ?? '';
?>

<?php if ($isDetailHero): ?>
    <!-- =====================================================================
     DETAIL PAGE HERO
     ===================================================================== -->
    <section class="detail-hero" style="background-image: url('<?= $heroBg ?>');">

        <div class="detail-hero-overlay"></div>

        <!-- Back button — top left -->
        <a href="/history" class="detail-hero-back">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
            <?= htmlspecialchars($section->labelText ?? 'Back to History') ?>
        </a>

        <div class="detail-hero-content">
            <h1 class="detail-hero-title">
                <span class="detail-hero-line1">
                    <?= htmlspecialchars($section->title ?? '') ?>
                </span>
            </h1>

            <a href="<?= htmlspecialchars($section->buttonUrl ?? '/history#tickets') ?>" class="detail-hero-btn">
                <?= htmlspecialchars($section->buttonText ?? 'Book a Tour') ?>
                <span class="detail-hero-btn-arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </span>
            </a>
        </div>

    </section>

<?php else: ?>
    <!-- =====================================================================
     LANDING PAGE HERO
     ===================================================================== -->
    <section class="hero-section">
        <div class="hero-section__bg" style="background-image: url('<?= $heroBg ?>')"></div>

        <div class="container hero-inner">
            <div class="row align-items-center">

                <!-- LEFT — Hero text + button -->
                <div class="col-12 col-md-6 hero-left">
                    <div class="hero-title-group">
                        <span class="hero-the"><?= htmlspecialchars($titleLine1) ?></span>
                        <span class="hero-history"><?= htmlspecialchars($section->title ?? '') ?></span>
                        <span class="hero-of-haarlem"><?= htmlspecialchars($titleLine2) ?></span>
                    </div>

                    <a href="<?= htmlspecialchars($section->buttonUrl ?? '#venues') ?>" class="hero-btn">
                        <?= htmlspecialchars($section->buttonText ?? 'Explore Historic Venues') ?>
                        <span class="hero-btn-arrow">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </span>
                    </a>
                </div>

                <!-- RIGHT — Sphere image card -->
                <div class="col-12 col-md-6 hero-right">
                    <?php if ($sphereImage): ?>
                        <div class="hero-sphere-wrapper">
                            <div class="hero-sphere">
                                <img
                                    src="<?= $asset_base . htmlspecialchars($sphereImage) ?>"
                                    alt="<?= htmlspecialchars($sphereCaption) ?>" />
                            </div>
                            <svg class="hero-sphere-svg-caption" viewBox="0 0 300 60" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <path id="captionArc" d="M 10,10 Q 150,70 290,10" />
                                </defs>
                                <text>
                                    <textPath href="#captionArc" startOffset="50%" text-anchor="middle">
                                        <?= htmlspecialchars($sphereCaption) ?>
                                    </textPath>
                                </text>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>
<?php endif; ?>