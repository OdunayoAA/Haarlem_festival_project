<?php
/** @var \App\Models\Yummy\YummyHero|object|null $data['hero'] */
$hero        = $data['hero'] ?? null;
$eventFolder = $viewFolder ?? 'yummy';

// Safe fallbacks to avoid null warnings
$title      = $hero->title      ?? 'Yummy Experience';
$address    = $hero->address    ?? '';
$city       = $hero->city       ?? '';
$sessions   = $hero->sessionCount ?? 0;
$cuisines   = $hero->cuisines   ?? '';
$imageFile  = $hero->heroImage  ?? '';

// Resolve image path with basic fallback
$imagePath = '/assets/' . htmlspecialchars($eventFolder) . '/' . htmlspecialchars((string)$imageFile ?: 'placeholder.jpg');
?>
<header class="hero-section py-5">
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
                <a href="#sessions" class="btn btn-brand btn-lg shadow">View Sessions</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($title) ?>" class="hero-img img-fluid shadow">
            </div>
        </div>
    </div>
</header>
