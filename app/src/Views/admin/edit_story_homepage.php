<?php

/** @var \App\ViewModels\Admin\StoryAdminHomepageViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;
$detailEditorHref = $viewModel->firstEventId > 0
    ? '/admin/story/detailpage/' . (int)$viewModel->firstEventId
    : '/admin/story/detailpage';

$csrfToken = $viewModel->csrf;

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function escapeNullableText(?string $value): string
{
    return escapeHtml((string)($value ?? ''));
}

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4 flex-grow-1">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-1">Story CMS — Homepage</h1>
            <div class="text-secondary small">Admin only</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/events/stories">View story page</a>
            <a class="btn btn-outline-secondary btn-sm" href="<?= escapeHtml($detailEditorHref) ?>">Edit detail page</a>
        </div>
    </div>

    <!--
        SECTION: Hero + About Content
        This section allows admins to edit the homepage hero (main banner) and about content, including images, titles, and descriptive text.
    -->
    <h2 class="h5 mb-2 cms-section-title cms-title-hero">Hero + About Content</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="homepage_content">
        <input type="hidden" name="return_to" value="/admin/story/homepage">

        <div class="row g-3 mb-4 cms-section cms-sec-hero">
            <div class="col-md-3">
                <label class="form-label">Hero eyebrow</label>
                <input class="form-control" name="hero_eyebrow"
                    value="<?= escapeNullableText($viewModel->heroEyebrow) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hero title</label>
                <input class="form-control" name="hero_title"
                    value="<?= escapeNullableText($viewModel->heroTitle) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hero subline</label>
                <input class="form-control" name="hero_subline"
                    value="<?= escapeNullableText($viewModel->heroSubline) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hero background image</label>
                <input class="form-control" type="file" name="hero_background_image_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->heroBackgroundImage) ?></div>
            </div>

            <div class="col-12">
                <label class="form-label">Hero subtitle</label>
                <textarea class="form-control" name="hero_subtitle"
                    rows="3"><?= escapeNullableText($viewModel->heroSubtitle) ?></textarea>
            </div>

            <div class="col-md-3">
                <label class="form-label">About chip label</label>
                <input class="form-control" name="about_chip_label"
                    value="<?= escapeNullableText($viewModel->aboutChipLabel) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">About title (HTML allowed)</label>
                <input class="form-control" name="about_title"
                    value="<?= escapeNullableText($viewModel->aboutTitle) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">About main image</label>
                <input class="form-control" type="file" name="about_main_image_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->aboutMainImage) ?></div>
            </div>

            <div class="col-md-6">
                <label class="form-label">About paragraph one</label>
                <textarea class="form-control" name="about_paragraph_one"
                    rows="5"><?= escapeNullableText($viewModel->aboutParagraphOne) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">About paragraph two</label>
                <textarea class="form-control" name="about_paragraph_two"
                    rows="5"><?= escapeNullableText($viewModel->aboutParagraphTwo) ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Main image caption</label>
                <input class="form-control" name="about_main_image_caption"
                    value="<?= escapeNullableText($viewModel->aboutMainImageCaption) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Primary button label</label>
                <input class="form-control" name="about_button_label"
                    value="<?= escapeNullableText($viewModel->aboutButtonLabel) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Primary button href</label>
                <input class="form-control" name="about_button_href"
                    value="<?= escapeNullableText($viewModel->aboutButtonHref) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Secondary button label</label>
                <input class="form-control" name="about_secondary_button_label"
                    value="<?= escapeNullableText($viewModel->aboutSecondaryButtonLabel) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Secondary button href</label>
                <input class="form-control" name="about_secondary_button_href"
                    value="<?= escapeNullableText($viewModel->aboutSecondaryButtonHref) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Gallery image 1</label>
                <input class="form-control" type="file" name="about_gallery_image_1_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->aboutGalleryImage1) ?></div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Gallery image 2</label>
                <input class="form-control" type="file" name="about_gallery_image_2_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->aboutGalleryImage2) ?></div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gallery image 3</label>
                <input class="form-control" type="file" name="about_gallery_image_3_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->aboutGalleryImage3) ?></div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gallery image 4</label>
                <input class="form-control" type="file" name="about_gallery_image_4_file" accept="image/*">
                <div class="form-text">Current:
                    <?= escapeNullableText($viewModel->aboutGalleryImage4) ?></div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Expect title</label>
                <input class="form-control" name="about_expect_title"
                    value="<?= escapeNullableText($viewModel->aboutExpectTitle) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Expect body</label>
                <textarea class="form-control" name="about_expect_body"
                    rows="3"><?= escapeNullableText($viewModel->aboutExpectBody) ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Budget title</label>
                <input class="form-control" name="about_budget_title"
                    value="<?= escapeNullableText($viewModel->aboutBudgetTitle) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Budget body</label>
                <textarea class="form-control" name="about_budget_body"
                    rows="3"><?= escapeNullableText($viewModel->aboutBudgetBody) ?></textarea>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary btn-sm" type="submit">Save Hero + About</button>
            </div>
        </div>
    </form>

    <!--
        SECTION: Highlights + Promo
        This section manages the homepage highlights (feature area) and promotional content, including filters and promo call-to-action.
    -->
    <h2 class="h5 mb-2 cms-section-title cms-title-explore">Highlights + Promo</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="homepage_content">
        <input type="hidden" name="return_to" value="/admin/story/homepage">

        <div class="row g-3 cms-section cms-sec-explore">
            <div class="col-md-6">
                <label class="form-label">Highlights title</label>
                <input class="form-control" name="highlights_title"
                    value="<?= escapeNullableText($viewModel->highlightsTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Filters label</label>
                <input class="form-control" name="highlights_filters_label"
                    value="<?= escapeNullableText($viewModel->highlightsFiltersLabel) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Filters CSV (comma separated)</label>
                <input class="form-control" name="highlights_filters_csv"
                    value="<?= escapeNullableText($viewModel->highlightsFiltersCsv) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Promo title</label>
                <input class="form-control" name="promo_title"
                    value="<?= escapeNullableText($viewModel->promoTitle) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Promo button label</label>
                <input class="form-control" name="promo_button_label"
                    value="<?= escapeNullableText($viewModel->promoButtonLabel) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Promo button href</label>
                <input class="form-control" name="promo_button_href"
                    value="<?= escapeNullableText($viewModel->promoButtonHref) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Promo body</label>
                <textarea class="form-control" name="promo_body"
                    rows="3"><?= escapeNullableText($viewModel->promoBody) ?></textarea>
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary btn-sm" type="submit">Save Highlights + Promo</button>
            </div>
        </div>
    </form>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>