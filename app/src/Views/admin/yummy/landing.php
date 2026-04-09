<?php

/** @var \App\ViewModels\Admin\Yummy\YummyLandingPageAdminViewModel $viewModel */
/** @var string $csrfToken */

$css = '/css/admin/cms-text-editor.css';
$input = $viewModel->state->input;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Edit Yummy Landing Page</h1>
            <div class="text-muted"><?= htmlspecialchars($viewModel->pageTitle) ?> /<?= htmlspecialchars($viewModel->slug) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($viewModel->formError !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Hero Banner</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Title</label><input type="text" name="hero_title" value="<?= htmlspecialchars($input->hero->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Label</label><input type="text" name="hero_label_text" value="<?= htmlspecialchars($input->hero->labelText) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Intro Text</label><textarea name="hero_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->hero->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Hero Image</label><input type="text" name="hero_image_url" value="<?= htmlspecialchars($input->hero->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Hero Image</label><input type="file" name="hero_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($input->hero->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->hero->imageUrl)) ?>" alt="Yummy hero preview" class="img-fluid rounded border admin-cms-preview-image"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">About Section</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Title</label><input type="text" name="about_title" value="<?= htmlspecialchars($input->about->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Label</label><input type="text" name="about_label_text" value="<?= htmlspecialchars($input->about->labelText) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Body</label><textarea name="about_body" rows="5" class="form-control" data-cms-text><?= htmlspecialchars($input->about->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Section Image</label><input type="text" name="about_image_url" value="<?= htmlspecialchars($input->about->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Section Image</label><input type="file" name="about_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($input->about->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($input->about->imageUrl)) ?>" alt="Yummy about preview" class="img-fluid rounded border admin-cms-preview-image"></div><?php endif; ?>
                </div>
            </div>
        </section>

        <?php foreach (['one' => $input->stepOne, 'two' => $input->stepTwo, 'three' => $input->stepThree] as $key => $step): ?>
        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">How It Works Step <?= ucfirst($key) ?></h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Step Title</label><input type="text" name="step_<?= $key ?>_title" value="<?= htmlspecialchars($step->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Step Text</label><textarea name="step_<?= $key ?>_body" rows="3" class="form-control" data-cms-text><?= htmlspecialchars($step->body) ?></textarea></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Step Icon Image</label><input type="text" name="step_<?= $key ?>_image_url" value="<?= htmlspecialchars($step->imageUrl) ?>" class="form-control"></div>
                    <div class="col-12 col-lg-6"><label class="form-label">Upload New Step Icon</label><input type="file" name="step_<?= $key ?>_image_upload" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                    <?php if ($step->imageUrl !== ''): ?><div class="col-12"><img src="<?= htmlspecialchars($viewModel->preview($step->imageUrl)) ?>" alt="Yummy step preview" class="img-fluid rounded border admin-cms-preview-image"></div><?php endif; ?>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <section class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Restaurant Cards Section</h2>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Section Title</label><input type="text" name="restaurant_cards_title" value="<?= htmlspecialchars($input->restaurantCards->title) ?>" class="form-control"></div>
                    <div class="col-12"><label class="form-label">Intro Text</label><textarea name="restaurant_cards_body" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($input->restaurantCards->body) ?></textarea></div>
                </div>
            </div>
        </section>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save Yummy Landing Page</button>
            <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
