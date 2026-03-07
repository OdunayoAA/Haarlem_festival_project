<?php
// sections/chef.php
/** @var \App\Models\PageSection $section */
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-4 text-center">
                <?php if ($section->imageUrl): ?>
                    <img src="/assets/yummy/<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? '') ?>"
                         class="rounded-circle shadow"
                         style="width:200px; height:200px; object-fit:cover;">
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($section->title ?? 'Meet the Chef') ?></h2>
                <p class="text-muted"><?= htmlspecialchars($section->content ?? '') ?></p>
            </div>
        </div>
    </div>
</section>