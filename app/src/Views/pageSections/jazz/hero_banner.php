<?php
$kickerText = $section->subtitle ?? 'WELCOME TO';
$titleText  = $section->title ?? 'HAARLEM JAZZ';
$tagline    = $section->content ?? 'CELEBRATING JAZZ SINCE 1949';
$imageUrl   = $section->imageUrl ?? 'header_image.png';
$buttonText = $section->buttonText ?? "SEE THE FESTIVAL'S JAZZ EVENTS";
$buttonUrl  = $section->buttonUrl ?? '#events';
$eventFolder = $viewFolder ?? 'jazz';
?>

<section class="hero">
      <div class="hero-bg">
            <img class="hero-bg__image" src="/assets/<?= htmlspecialchars($eventFolder) ?>/<?= htmlspecialchars($imageUrl) ?>"
                  alt="<?= htmlspecialchars($titleText) ?>">
      </div>

      <div class="hero-overlay"></div>

      <div class="hero-inner">
            <div class="hero-left">
                  <p class="hero-kicker"><?= htmlspecialchars($kickerText) ?></p>

                  <h1 class="hero-title"><?= htmlspecialchars($titleText) ?></h1>

                  <a class="button button-primary" href="<?= htmlspecialchars($buttonUrl) ?>">
                        <?= htmlspecialchars($buttonText) ?>
                  </a>
            </div>

            <div class="hero-right">
                  <p class="hero-tagline"><?= nl2br(htmlspecialchars($tagline)) ?></p>
            </div>
      </div>

      <button class="scroll-down" type="button"
            onclick="document.querySelector('#about')?.scrollIntoView({behavior:'smooth'})">
            <img src="/assets/<?= htmlspecialchars($eventFolder) ?>/arrow_down_<?= htmlspecialchars($eventFolder) ?>.svg" alt="Scroll down">
      </button>
</section>