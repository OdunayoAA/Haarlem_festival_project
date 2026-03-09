<?php
/** @var \App\Models\Yummy\YummyHero $data['hero'] */
$hero  = $data['hero'];
$image = '/assets/yummy/' . htmlspecialchars($hero->heroImage ?? '');
?>
<header class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                <h1 class="hero-title mb-4"><?= htmlspecialchars($hero->title) ?></h1>
                <p class="lead text-muted mb-2">
                    <?= htmlspecialchars($hero->address) ?> · <?= htmlspecialchars($hero->city) ?>
                </p>
                <p class="text-muted small mb-4">
                    <?= $hero->sessionCount ?> sessions · <?= htmlspecialchars($hero->cuisines ?? '') ?>
                </p>
                <a href="#sessions" class="btn btn-brand btn-lg shadow">View Sessions</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="<?= $image ?>" alt="<?= htmlspecialchars($hero->title) ?>" class="hero-img img-fluid shadow">
            </div>
        </div>
    </div>
</header>