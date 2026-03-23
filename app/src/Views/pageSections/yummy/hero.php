<?php
// Hero for Yummy detail pages.
// Uses enriched section properties: $section->hero (YummyHero) and $section->detail_hero (fallback image).
/** @var \App\Models\PageSection $section */
/** @var string $viewFolder */
$eventFolder = $viewFolder ?? 'yummy';
$hero        = $section->hero ?? null;

$title      = $hero->title        ?? ($section->title ?? 'Yummy Experience');
$address    = $hero->address      ?? '';
$city       = $hero->city         ?? '';
$sessions   = $hero->sessionCount ?? 0;
$cuisines   = $hero->cuisines     ?? '';

$imageFile = $hero->heroImage ?? $section->detail_hero ?? 'placeholder.jpg';
$imagePath = '/assets/' . htmlspecialchars($eventFolder) . '/' . htmlspecialchars((string)$imageFile);
?>
<header class="hero-section py-5 position-relative">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($title) ?></h1>
                <?php if ($hero): ?>
                    <p class="lead text-muted mb-2">
                        <?= htmlspecialchars($address) ?>
                        <?php if (!empty($city)): ?> · <?= htmlspecialchars($city) ?><?php endif; ?>
                    </p>
                    <p class="text-muted small mb-1">
                        <?= (int)$sessions ?> sessions
                        <?php if (!empty($cuisines)): ?> · <?= htmlspecialchars($cuisines) ?><?php endif; ?>
                    </p>
                <?php endif; ?>
                <!-- price hidden in hero per request -->
                <a href="#sessions" class="btn btn-brand btn-lg shadow hero_btn">View Sessions</a>
            </div>
            <div class="col-md-6 text-center">
                <div class="hero-img-container">
                    <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($title) ?>" class="hero-img img-fluid shadow">
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="hero-bg-shape"></div> -->
</header>
