<?php
/** @var \App\Models\Database\Content\PageSection $section */

$badgeText = $section->labelText ?? 'About us';
?>

<section class="py-5 yummy-about-detail-bg mt-5">
    <div class="container ">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h2 class="fw-bold yummy-about-detail-title">
                    <span class="yummy-about-detail-accent"></span>
                    <?= htmlspecialchars($section->title ?? 'About'); ?>
                </h2>
            </div>

            <div class="col-md-6">
                <span class="badge bg-light text-muted rounded-pill mb-3 border border-dark"><?= htmlspecialchars($badgeText) ?></span>

                <p class="text-muted yummy-about-detail-text">
                    <?= nl2br(htmlspecialchars($section->content ?? '')); ?>
                </p>
            </div>
        </div>
    </div>
</section>
