<?php
$titleText = $section->title ?? 'The Jazz Experience';
$content   = $section->content ?? '';
$imageUrl  = $section->imageUrl ?? 'taste-of-true-jazz.jpg';
?>

<section id="about" class="about-section">
      <div class="about-container">
            <div class="about__media">
                  <div class="taste-card">
                        <img class="taste-card__img" src="/assets/jazz/<?= htmlspecialchars($imageUrl) ?>"
                              alt="<?= htmlspecialchars($titleText) ?>">

                        <div class="card__label">
                              <small>Where love meets adventure</small>
                              <strong>A Taste of True Jazz</strong>
                        </div>
                  </div>
            </div>

            <div class="about__text">
                  <div class="section-title">
                        <h2><?= nl2br(htmlspecialchars($titleText)) ?></h2>
                  </div>

                  <p><?= nl2br(htmlspecialchars($content)) ?></p>
            </div>
      </div>
</section>