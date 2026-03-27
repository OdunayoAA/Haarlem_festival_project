<?php
/** @var \App\Models\PageSection $section */

$payload = json_decode($section->content ?? '{}', true) ?: [];
$body = trim((string) ($payload['body'] ?? $section->content ?? ''));
$arcText = trim((string) ($payload['arcText'] ?? 'Meet the Chef!'));
?>
<section class="chef-section">
    <div class="chef-container">
        <div class="chef-text-col">
            <h2 class="chef-title"><?= htmlspecialchars($section->title ?? 'Chef') ?></h2>
            <p class="chef-description">
                <?= htmlspecialchars($body) ?>
            </p>
        </div>

        <div class="chef-image-col">
            <div class="chef-image-wrapper">
                <?php if ($section->imageUrl): ?>
                <img src="<?= htmlspecialchars($section->imageUrl) ?>"
                    alt="<?= htmlspecialchars($section->title ?? 'Chef') ?>"
                    class="chef-img">
                <?php endif; ?>

                <svg class="curved-text-svg" viewBox="0 0 280 280" preserveAspectRatio="xMidYMid meet">
                    <defs>
                        <path id="text-arc" d="M 140, 15 A 125, 125 0 0, 1 140, 265" fill="transparent" />
                    </defs>
                    <text class="curved-text">
                        <textPath href="#text-arc" startOffset="50%" text-anchor="middle"><?= htmlspecialchars($arcText) ?></textPath>
                    </text>
                </svg>
            </div>
        </div>
    </div>
</section>
