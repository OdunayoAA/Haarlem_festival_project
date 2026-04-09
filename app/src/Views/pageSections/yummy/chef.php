<?php
/** @var \App\Models\Database\Content\PageSection $section */
$payload = json_decode($section->content ?? '{}', true) ?: [];
$body    = trim((string) ($payload['body'] ?? $section->content ?? ''));
$arcText = trim((string) ($payload['arcText'] ?? 'Meet the Chef!'));
?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-md-6">
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($section->title ?? 'Chef') ?></h2>
                <p class="text-muted"><?= htmlspecialchars($body) ?></p>
            </div>

            <?php if ($section->imageUrl): ?>
            <div class="col-md-6 text-center">
                <div class="position-relative d-inline-block">
                    <img src="<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? 'Chef') ?>"
                         class="img-fluid rounded-circle shadow"
                         style="max-width:280px;">
                    <svg class="position-absolute top-0 start-0 w-100 h-100 pe-none"
                         viewBox="0 0 280 280">
                        <defs>
                            <path id="chef-arc" d="M 140,15 A 125,125 0 0,1 140,265" fill="transparent"/>
                        </defs>
                        <text fill="#e6a817" font-size="16" font-weight="bold" letter-spacing="2">
                            <textPath href="#chef-arc" startOffset="50%" text-anchor="middle">
                                <?= htmlspecialchars($arcText) ?>
                            </textPath>
                        </text>
                    </svg>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>
