<?php
/* ------------------------------------------------------------------
   PARTIAL: stroll_section.php
   $section->title   → "A Stroll through History"
   $section->content → subtext paragraph
   ------------------------------------------------------------------ */
?>

<section class="stroll-section">
  <div class="container">
    <h1 class="stroll-heading">
      <?= htmlspecialchars($section->title ?? '') ?>
    </h1>
    <p class="stroll-subtext">
      <?= htmlspecialchars($section->content ?? '') ?>
    </p>
  </div>
</section>