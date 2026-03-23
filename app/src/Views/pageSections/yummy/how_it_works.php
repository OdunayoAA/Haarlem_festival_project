<?php
// step block driven by page_sections
// Uses $section->title (step title), $section->content (body), $section->imageUrl (icon)
?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column align-items-center text-center gap-3">
            <?php if (!empty($section->imageUrl)): ?>
            <div class="yummy-hiw-badge flex-shrink-0">
                <img class="img-fluid shadow-sm object-fit-cover yummy-hiw-avatar"
                     src="/assets/yummy/<?= htmlspecialchars($section->imageUrl) ?>"
                     alt="<?= htmlspecialchars($section->title ?? 'Step') ?>">
            </div>
            <?php endif; ?>
            <div>
                <p class="text-muted mb-0 small yummy-hiw-text"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
        </div>
    </div>
</section>
