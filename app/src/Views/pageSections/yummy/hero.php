<?php
/** @var \App\Models\Database\Content\PageSection $section */

$hero = $section->hero ?? null;
$title = $hero->title ?? ($section->title ?? 'Yummy Experience');
$address = $hero->address ?? '';
$city = $hero->city ?? '';
$sessions = $hero->sessionCount ?? 0;
$cuisines = $hero->cuisines ?? '';
$imagePath = (string) ($hero->heroImage ?? $section->detail_hero ?? '');
$eyebrow = $section->labelText ?? 'Taste Haarlem at';
$buttonText = $section->buttonText ?? 'View Sessions';
$buttonUrl = trim((string) ($section->buttonUrl ?? ''));
?>
<header class="hero-section py-5 position-relative">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3"><?= htmlspecialchars($eyebrow) ?></div>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($title) ?></h1>
                <?php if ($hero): ?>
                <p class="lead text-muted mb-2">
                    <?= htmlspecialchars($address) ?>
                    <?php if ($city !== ''): ?> &middot; <?= htmlspecialchars($city) ?><?php endif; ?>
                </p>
                <p class="text-muted small mb-1">
                    <?= (int) $sessions ?> sessions
                    <?php if ($cuisines !== ''): ?> &middot; <?= htmlspecialchars($cuisines) ?><?php endif; ?>
                </p>
                <?php endif; ?>
                <?php if ($buttonUrl !== ''): ?>
                <a href="<?= htmlspecialchars($buttonUrl) ?>" class="btn btn-brand btn-lg shadow hero_btn"><?= htmlspecialchars($buttonText) ?></a>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-center">
                <?php if ($imagePath !== ''): ?>
                <div class="hero-img-container">
                    <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($title) ?>" class="hero-img img-fluid shadow">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
