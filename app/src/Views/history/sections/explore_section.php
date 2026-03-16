<?php
/* ------------------------------------------------------------------
   PARTIAL: explore_section.php
   Used by: Landing page (JSON content + grid)
            Detail pages (plain text content + image)
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

// Try to decode as JSON first
$extra = history_decode_content($section->content ?? '');
$isDetailExplore = empty($extra) && !empty($section->imageUrl);

if ($isDetailExplore):
  // ── DETAIL PAGE explore section ──────────────────────────────────

  $imageSrc = '';
  if (!empty($data['image']) && $data['image'] instanceof \App\Models\Image) {
      $imageSrc = $asset_base . htmlspecialchars($data['image']->fileName);
  } elseif (!empty($section->imageUrl)) {
      $imageSrc = $asset_base . htmlspecialchars($section->imageUrl);
  }
?>

<!-- =====================================================================
     DETAIL SECTION 2 — EXPLORE
     ===================================================================== -->
<section class="detail-section detail-section--explore">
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

      <!-- Right — badge, title, body -->
      <div class="col-12 col-md-6">
        <div class="detail-text-block">

          <h2 class="detail-section-title">
            <?= nl2br(htmlspecialchars($section->title ?? '')) ?>
          </h2>

          <?php if (!empty($section->labelText)): ?>
            <span class="detail-badge">
              <?= htmlspecialchars($section->labelText) ?>
            </span>
          <?php endif; ?>

          <div class="detail-body-bordered">
            <?= nl2br(htmlspecialchars($section->content ?? '')) ?>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<?php else:
  // ── LANDING PAGE explore section ─────────────────────────────────

  $body = $extra['body'] ?? '';
  $grid = $extra['grid'] ?? [];
?>

<!-- =====================================================================
     LANDING SECTION — EXPLORE
     ===================================================================== -->
<section class="explore-section">
  <div class="container-fluid px-0">
    <div class="row g-0 align-items-center">

      <!-- LEFT — Text content -->
      <div class="col-12 col-lg-6 explore-left">

        <span class="explore-badge">
          <?= htmlspecialchars($section->labelText ?? 'Explore') ?>
        </span>

        <h1 class="explore-heading">
          <?= nl2br(htmlspecialchars($section->title ?? '')) ?>
        </h1>

        <p class="explore-paragraph">
          <?= nl2br(htmlspecialchars($body)) ?>
        </p>

        <a href="<?= htmlspecialchars($section->buttonUrl ?? '#tickets') ?>" class="explore-btn">
          <?= htmlspecialchars($section->buttonText ?? 'Book your Tickets') ?>
          <span class="explore-btn-arrow">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <line x1="5" y1="12" x2="19" y2="12"/>
              <polyline points="12 5 19 12 12 19"/>
            </svg>
          </span>
        </a>

      </div>

      <!-- RIGHT — 2x2 grid -->
      <div class="col-12 col-lg-6">
        <div class="explore-right">
          <?php if (!empty($grid)): ?>
            <?php foreach ($grid as $card): ?>
              <?php if ($card['type'] === 'image'): ?>
                <div class="explore-card explore-card-image">
                  <img
                    src="<?= $asset_base . htmlspecialchars($card['image'] ?? '') ?>"
                    alt="<?= htmlspecialchars($card['overlay_text'] ?? '') ?>"
                  />
                  <div class="explore-card-overlay">
                    <?= htmlspecialchars($card['overlay_text'] ?? '') ?>
                  </div>
                </div>
              <?php else: ?>
                <div class="explore-card explore-card-text">
                  <p><?= htmlspecialchars($card['text'] ?? '') ?></p>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No grid content available.</p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<?php endif; ?>