<?php
/* ------------------------------------------------------------------
   PARTIAL: relevance_section.php
   Used by: Detail pages — Section 4 (image left, text right)
   $section->title    → "Relevance to Haarlem"
   $section->content  → body text
   $section->subtitle → image caption
   $section->imageUrl → fallback image filename
   $data['image']     → Image object from images table
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

$imageSrc = '';
if (!empty($data['image']) && $data['image'] instanceof \App\Models\Image) {
    $imageSrc = $asset_base . htmlspecialchars($data['image']->fileName);
} elseif (!empty($section->imageUrl)) {
    $imageSrc = $asset_base . htmlspecialchars($section->imageUrl);
}
?>

<!-- =====================================================================
     DETAIL SECTION 4 — RELEVANCE
     ===================================================================== -->
<section class="detail-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left — image with caption overlay -->
      <div class="col-12 col-md-6">
        <div class="detail-image-card">
          <img
            src="<?= $imageSrc ?>"
            alt="<?= htmlspecialchars($section->subtitle ?? '') ?>"
            class="detail-image"
          />
          <div class="detail-image-caption">
            <?= htmlspecialchars($section->subtitle ?? '') ?>
          </div>
        </div>
      </div>

      <!-- Right — title and body -->
      <div class="col-12 col-md-6">
        <div class="detail-text-block">

          <h2 class="detail-section-title">
            <?= nl2br(htmlspecialchars($section->title ?? '')) ?>
          </h2>

          <div class="detail-body-bordered">
            <?= nl2br(htmlspecialchars($section->content ?? '')) ?>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>