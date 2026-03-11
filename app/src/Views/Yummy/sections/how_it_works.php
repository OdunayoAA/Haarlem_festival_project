<?php
// step block driven by page_sections
// Uses $section->title (step title), $section->content (body), $section->imageUrl (icon)
?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column align-items-center text-center gap-3">
            <?php if (!empty($section->imageUrl)): ?>
            <div style="width:140px; height:140px; background: linear-gradient(135deg, #FE8A00 0%, #e3a84a 100%); display: flex; align-items: center; justify-content: center; border-radius: 50%;" class="flex-shrink-0">
            <img src="/assets/yummy/<?= htmlspecialchars($section->imageUrl) ?>"
             alt="<?= htmlspecialchars($section->title ?? 'Step') ?>"
             class="img-fluid shadow-sm object-fit-cover"
             style="width:90px; height:90px; border-radius: 50%;">
            </div>
            <?php endif; ?>
            <div>
                <p class="text-muted mb-0 small" style="color: var(--text-color-Black, #000); text-align: center; font-family: Inter; font-size: 16px; font-style: normal; font-weight: 400; line-height: 22px;"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
        </div>
    </div>
</section>
