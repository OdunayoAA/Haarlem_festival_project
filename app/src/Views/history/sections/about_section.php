<?php
/* ------------------------------------------------------------------
   PARTIAL: about_section.php
   Used by: History landing page
   $section->title      → "A City Of Resilience & Creation"
   $section->subtitle   → "Where History Lives"
   $section->labelText  → "About"
   $section->imageUrl   → fallback image filename
   $section->content    → paragraph text
   $data['image']       → image row from images table
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

// Resolve image — prefer images table, fall back to imageUrl
$imageSrc = !empty($data['image'])
    ? $asset_base . htmlspecialchars($data['image']['file_name'] ?? $data['image']['fileName'] ?? '')
    : $asset_base . htmlspecialchars($section->imageUrl ?? '');
?>

<!-- =====================================================================
     SECTION: ABOUT
     ===================================================================== -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-stretch">

            <!-- LEFT — Image card with inner transparent card + blur footer -->
            <div class="col-12 col-md-6 about-left">
                <div class="about-image-card" style="background-image: url('<?= $imageSrc ?>');">

                    <!-- Inner transparent card -->
                    <div class="about-inner-card">
                        <div class="about-inner-card-footer">

                            <!-- Bullet + label -->
                            <div class="about-card-label">
                                <span class="about-card-bullet"></span>
                                <span class="about-card-label-text">
                                    <?= htmlspecialchars($section->subtitle ?? 'Where History Lives') ?>
                                </span>
                            </div>

                            <!-- Title -->
                            <h3 class="about-card-title">A Legacy in Stone</h3>

                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT — Text content -->
            <div class="col-12 col-md-6 about-right">

                <!-- Badge -->
                <span class="about-badge">
                    <?= htmlspecialchars($section->labelText ?? 'About') ?>
                </span>

                <!-- Heading -->
                <h1 class="about-heading">
                    <?= nl2br(htmlspecialchars($section->title ?? '')) ?>
                </h1>

                <!-- Paragraph -->
                <p class="about-paragraph">
                    <?= nl2br(htmlspecialchars($section->content ?? '')) ?>
                </p>

            </div>

        </div>
    </div>
</section>