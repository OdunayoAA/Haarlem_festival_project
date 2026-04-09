<!-- <?php
/** @var \App\Models\Database\Content\PageSection $section */
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <h3 class="fw-bold mb-2"><?= htmlspecialchars($section->title ?? '') ?></h3>
                <?php if (!empty($section->content)): ?>
                    <div class="text-muted mb-3"><?= $section->content ?></div>
                <?php endif; ?>
                <?php if (!empty($section->button_text) && !empty($section->button_url)): ?>
                    <a class="btn btn-warning" href="<?= htmlspecialchars($section->button_url) ?>"><?= htmlspecialchars($section->button_text) ?></a>
                <?php endif; ?>
            </div>
            <?php if (!empty($section->image_url ?? '')): ?>
                <div class="col-md-6">
                    <img src="<?= htmlspecialchars($section->image_url) ?>" alt="<?= htmlspecialchars($section->title ?? '') ?>" class="img-fluid rounded-3 shadow">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section> -->
