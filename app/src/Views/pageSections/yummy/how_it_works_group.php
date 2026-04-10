<?php
/**
 * Displays all how_it_works steps in one row with heading
 * @var \App\Models\Database\Content\PageSection[] $steps
 */
?>
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold yummy-hiw-heading">How It <span class="yummy-hiw-title-em">Works?</span></h2>
    </div>
    <div class="yummy-hiw-row d-flex gap-3 justify-content-center flex-nowrap text-center">
      <?php foreach ($steps as $section): ?>
      <div class="text-center yummy-hiw-card">
        <div class="d-inline-flex align-items-center justify-content-center mb-3 yummy-hiw-icon">
          <img src="<?= htmlspecialchars($section->imageUrl ?? '') ?>"
               alt="<?= htmlspecialchars($section->title ?? 'Step') ?>"
               class="yummy-hiw-icon-img">
        </div>
        <h6 class="fw-semibold small mb-1"><?= htmlspecialchars($section->title ?? '') ?></h6>
        <p class="small text-muted px-2 mb-0"><?= htmlspecialchars($section->content ?? '') ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
