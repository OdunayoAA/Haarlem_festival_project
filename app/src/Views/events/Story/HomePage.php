<?php

/** @var \App\ViewModels\Story\StoryLandingPageViewModel $vm */

$title = $vm->title;
$css   = $vm->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="story-page flex-grow-1">
    <section class="story-hero"
        style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.2) 100%), url('<?= htmlspecialchars((string)($vm->heroImage ?? ''), ENT_QUOTES, 'UTF-8') ?>');">
        <div class="story-hero__overlay">
            <div class="container">
                <div class="story-hero__content">
                    <h1 class="story-hero__title"><?= htmlspecialchars($vm->heroTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="story-hero__description"><?= htmlspecialchars($vm->heroSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="story-about container">
        <div class="story-about__left">
            <img src="<?= htmlspecialchars((string)($vm->aboutImage ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="Stories in Haarlem">
        </div>

        <div class="story-about__right">
            <div class="story-about__intro">
                <h2><?= htmlspecialchars($vm->aboutTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($vm->aboutBody, ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div class="story-about__details">
                <div class="story-mini-grid">
                    <?php foreach ($vm->howItWorksSteps as $index => $step): ?>
                        <img src="<?= htmlspecialchars((string)($step->imageUrl ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            alt="Step <?= $index + 1 ?>">
                    <?php endforeach; ?>
                </div>

                <div class="story-about__info">
                    <?php foreach ($vm->howItWorksSteps as $step): ?>
                        <h3><?= htmlspecialchars($step->title, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($step->content, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="story-highlights container">
        <h2><?= htmlspecialchars($vm->cardsIntroTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($vm->cardsIntroBody, ENT_QUOTES, 'UTF-8') ?></p>

        <div class="story-cards">
            <?php foreach ($vm->events as $event): ?>
                <article class="story-card">
                    <img src="<?= htmlspecialchars((string)($event->hero_image ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="story-card__body">
                        <h4><?= htmlspecialchars($event->title, ENT_QUOTES, 'UTF-8') ?></h4>
                        <p><?= htmlspecialchars((string)($event->description ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="<?= htmlspecialchars('/events/stories/' . $event->slug, ENT_QUOTES, 'UTF-8') ?>">View details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../../partials/footer.php'; ?>