<?php

/** @var \App\ViewModels\Admin\StoryAdminHomepageViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;
$detailEditorHref = $viewModel->firstEventId > 0
    ? '/admin/story/detailpage/' . (int)$viewModel->firstEventId
    : '/admin/story/detailpage';

$csrfToken = $viewModel->csrf;
$storyCards = $viewModel->storyCards;
$minimumRows = max(6, count($storyCards) + 2);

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
            <a class="btn btn-outline-secondary btn-sm" href="/stories">View story page</a>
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
        <input type="hidden" name="highlights_title" value="<?= escapeNullableText($viewModel->highlightsTitle) ?>">
        <input type="hidden" name="highlights_intro_body"
            value="<?= escapeNullableText($viewModel->highlightsIntroBody) ?>">
        <input type="hidden" name="highlights_filters_label"
            value="<?= escapeNullableText($viewModel->highlightsFiltersLabel) ?>">
        <input type="hidden" name="highlights_filters_csv"
            value="<?= escapeNullableText($viewModel->highlightsFiltersCsv) ?>">
        <input type="hidden" name="promo_title" value="<?= escapeNullableText($viewModel->promoTitle) ?>">
        <input type="hidden" name="promo_button_label" value="<?= escapeNullableText($viewModel->promoButtonLabel) ?>">
        <input type="hidden" name="promo_button_href" value="<?= escapeNullableText($viewModel->promoButtonHref) ?>">
        <input type="hidden" name="promo_body" value="<?= escapeNullableText($viewModel->promoBody) ?>">
        <input type="hidden" name="hero_current_image"
            value="<?= escapeNullableText($viewModel->heroBackgroundImage) ?>">
        <input type="hidden" name="about_main_current_image"
            value="<?= escapeNullableText($viewModel->aboutMainImage) ?>">
        <input type="hidden" name="about_gallery_image_1_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage1) ?>">
        <input type="hidden" name="about_gallery_image_2_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage2) ?>">
        <input type="hidden" name="about_gallery_image_3_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage3) ?>">
        <input type="hidden" name="about_gallery_image_4_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage4) ?>">

        <div class="row g-3 mb-4 cms-section cms-sec-hero">
            <div class="col-md-3">
                <label class="form-label">Hero eyebrow</label>
                <input class="form-control" name="hero_eyebrow"
                    value="<?= escapeNullableText($viewModel->heroEyebrow) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hero title</label>
                <input class="form-control" name="hero_title" value="<?= escapeNullableText($viewModel->heroTitle) ?>">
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
        <input type="hidden" name="hero_title" value="<?= escapeNullableText($viewModel->heroTitle) ?>">
        <input type="hidden" name="hero_eyebrow" value="<?= escapeNullableText($viewModel->heroEyebrow) ?>">
        <input type="hidden" name="hero_subline" value="<?= escapeNullableText($viewModel->heroSubline) ?>">
        <input type="hidden" name="hero_subtitle" value="<?= escapeNullableText($viewModel->heroSubtitle) ?>">
        <input type="hidden" name="about_chip_label" value="<?= escapeNullableText($viewModel->aboutChipLabel) ?>">
        <input type="hidden" name="about_title" value="<?= escapeNullableText($viewModel->aboutTitle) ?>">
        <input type="hidden" name="about_paragraph_one"
            value="<?= escapeNullableText($viewModel->aboutParagraphOne) ?>">
        <input type="hidden" name="about_paragraph_two"
            value="<?= escapeNullableText($viewModel->aboutParagraphTwo) ?>">
        <input type="hidden" name="about_main_image_caption"
            value="<?= escapeNullableText($viewModel->aboutMainImageCaption) ?>">
        <input type="hidden" name="about_button_label" value="<?= escapeNullableText($viewModel->aboutButtonLabel) ?>">
        <input type="hidden" name="about_button_href" value="<?= escapeNullableText($viewModel->aboutButtonHref) ?>">
        <input type="hidden" name="about_secondary_button_label"
            value="<?= escapeNullableText($viewModel->aboutSecondaryButtonLabel) ?>">
        <input type="hidden" name="about_secondary_button_href"
            value="<?= escapeNullableText($viewModel->aboutSecondaryButtonHref) ?>">
        <input type="hidden" name="about_expect_title" value="<?= escapeNullableText($viewModel->aboutExpectTitle) ?>">
        <input type="hidden" name="about_expect_body" value="<?= escapeNullableText($viewModel->aboutExpectBody) ?>">
        <input type="hidden" name="about_budget_title" value="<?= escapeNullableText($viewModel->aboutBudgetTitle) ?>">
        <input type="hidden" name="about_budget_body" value="<?= escapeNullableText($viewModel->aboutBudgetBody) ?>">
        <input type="hidden" name="hero_current_image"
            value="<?= escapeNullableText($viewModel->heroBackgroundImage) ?>">
        <input type="hidden" name="about_main_current_image"
            value="<?= escapeNullableText($viewModel->aboutMainImage) ?>">
        <input type="hidden" name="about_gallery_image_1_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage1) ?>">
        <input type="hidden" name="about_gallery_image_2_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage2) ?>">
        <input type="hidden" name="about_gallery_image_3_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage3) ?>">
        <input type="hidden" name="about_gallery_image_4_current"
            value="<?= escapeNullableText($viewModel->aboutGalleryImage4) ?>">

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
                <label class="form-label">Highlights intro body</label>
                <textarea class="form-control" name="highlights_intro_body"
                    rows="3"><?= escapeNullableText($viewModel->highlightsIntroBody) ?></textarea>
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

    <!--
        SECTION: Story Cards Manager
        This section lets admins edit the public card rows (text, links, and images) saved in Story landing content.
    -->
    <h2 class="h5 mb-2 cms-section-title cms-title-intro">Story Cards Manager</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="story_cards">
        <input type="hidden" name="return_to" value="/admin/story/homepage">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="fw-semibold">Story cards</div>
            <span class="small text-secondary">Edit existing rows or leave empty rows blank</span>
        </div>

        <div class="cms-section cms-sec-intro">
            <div class="row g-3">
                <?php for ($rowIndex = 0; $rowIndex < $minimumRows; $rowIndex++): ?>
                    <?php $card = $storyCards[$rowIndex] ?? null; ?>
                    <div class="col-12">
                        <div class="border rounded-3 p-3">
                            <div class="fw-semibold mb-3">Card <?= $rowIndex + 1 ?></div>

                            <input type="hidden" name="card_current_image[]"
                                value="<?= escapeNullableText((string)($card?->image ?? '')) ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Title</label>
                                    <input class="form-control" name="card_title[]"
                                        value="<?= escapeNullableText((string)($card?->title ?? '')) ?>">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Meta</label>
                                    <input class="form-control" name="card_meta[]"
                                        value="<?= escapeNullableText((string)($card?->meta ?? '')) ?>">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Price</label>
                                    <input class="form-control" name="card_price[]"
                                        value="<?= escapeNullableText((string)($card?->price ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Time</label>
                                    <input class="form-control" name="card_time[]"
                                        value="<?= escapeNullableText((string)($card?->time ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <input class="form-control" name="card_location[]"
                                        value="<?= escapeNullableText((string)($card?->location ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Details link</label>
                                    <input class="form-control" name="card_href[]"
                                        value="<?= escapeNullableText((string)($card?->href ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Upload image</label>
                                    <input class="form-control" type="file" name="card_image[]" accept="image/*">
                                    <?php if ((string)($card?->image ?? '') !== ''): ?>
                                        <div class="form-text">Current: <?= escapeNullableText((string)($card?->image ?? '')) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="form-text">No image set yet.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>

                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit">Save Story Cards</button>
                </div>
            </div>
        </div>
    </form>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>