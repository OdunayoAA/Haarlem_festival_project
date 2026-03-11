<?php
/** @var \App\Models\PageSection $section */

?>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h2 class="fw-bold" style="font-size: 48px; position: relative; padding-left: 20px;">
                    <span style="position: absolute; left: 0; top: 0; width: 5px; height: 100%; background-color: #E8832C; border-radius: 2px;"></span>
                    <?= htmlspecialchars($section->title ?? 'About'); ?>
                </h2>
            </div>

            <div class="col-md-6">
                <span class="badge bg-light text-muted rounded-pill mb-3 border border-dark">About us</span>

                <p class="text-muted" style="font-size: 18px; line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($section->content ?? '')); ?>
                </p>
            </div>
        </div>
    </div>
</section>
