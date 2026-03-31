<?php
/** @var \App\Models\PageSection $section */

$kickerText = $section->subtitle ?? 'WELCOME TO';
$titleText  = $section->title ?? 'HAARLEM JAZZ';
$tagline    = $section->content ?? 'CELEBRATING JAZZ SINCE 1949';
$imageUrl   = $section->imageUrl ?? '';
$buttonText = $section->buttonText ?? "SEE THE FESTIVAL'S JAZZ EVENTS";
$buttonUrl  = $section->buttonUrl ?? '';
?>

<section class="hero">
      <div class="hero-bg">
            <img class="hero-bg__image" src="<?= htmlspecialchars($imageUrl) ?>"
                  alt="<?= htmlspecialchars($titleText) ?>">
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
