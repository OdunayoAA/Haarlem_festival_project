<?php
/** @var \App\Models\Yummy\YummyHero|object|null $data['hero'] */
$hero       = $data['hero'] ?? null;
$imageFile  = $hero->heroImage ?? '';
$image      = '/assets/yummy/' . htmlspecialchars((string)$imageFile);
?>
<header class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($hero->title) ?></h1>
                <?php if ($hero): ?>
                    <p class="lead text-muted mb-2">
                        <?= htmlspecialchars((string)($hero->address ?? '')) ?>
                        <?php if (!empty($hero->city ?? '')): ?> · <?= htmlspecialchars((string)$hero->city) ?><?php endif; ?>
                    </p>
                    <p class="text-muted small mb-1">
                        <?= (int)($hero->sessionCount ?? 0) ?> sessions
                        <?php if (!empty($hero->cuisines ?? '')): ?> · <?= htmlspecialchars((string)$hero->cuisines) ?><?php endif; ?>
                    </p>
                <?php endif; ?>
                <!-- price hidden in hero per request -->
                <a href="#sessions" class="btn btn-brand btn-lg shadow">View Sessions</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="<?= $image ?>" alt="<?= htmlspecialchars($hero->title) ?>" class="hero-img img-fluid shadow">
            </div>
        </div>
    </div>
</header>
