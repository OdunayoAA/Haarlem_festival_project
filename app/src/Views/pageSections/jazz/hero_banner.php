<?php
/** @var \App\Models\Database\Content\PageSection $section */

$kickerText = trim((string) ($section->subtitle ?? 'WELCOME TO'));
$titleText = trim((string) ($section->title ?? 'HAARLEM JAZZ'));
$tagline = (string) ($section->content ?? 'CELEBRATING JAZZ SINCE 1949');
$imageUrl = trim((string) ($section->imageUrl ?? ''));
$buttonText = trim((string) ($section->buttonText ?? "See the festival's jazz events."));
$buttonUrl = trim((string) ($section->buttonUrl ?? ''));
?>

<section class="hero">
      <div class="hero-bg">
            <?php if ($imageUrl !== ''): ?>
            <img class="hero-bg__image" src="<?= htmlspecialchars($imageUrl) ?>"
                  alt="<?= htmlspecialchars($titleText) ?>">
            <?php endif; ?>
      </div>


      <div class="hero-overlay"></div>

      <div class="hero-inner">
            <div class="hero-left">
                  <p class="hero-kicker"><?= htmlspecialchars($kickerText) ?></p>
                  <h1 class="hero-title"><?= htmlspecialchars($titleText) ?></h1>

                  <?php if ($buttonUrl !== ''): ?>
                  <a class="button button-primary" href="<?= htmlspecialchars($buttonUrl) ?>">
                        <?= htmlspecialchars($buttonText) ?>
                  </a>
                  <?php endif; ?>
            </div>

            <div class="hero-right">
                  <p class="hero-tagline"><?= nl2br(htmlspecialchars($tagline)) ?></p>
            </div>
      </div>

      <button class="scroll-down" type="button"
            onclick="document.querySelector('#about')?.scrollIntoView({behavior:'smooth'})">
            <img src="/assets/jazz/arrow_down_jazz.svg" alt="Scroll down">
      </button>
</section>
