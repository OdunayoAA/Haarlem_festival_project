<?php

/** @var \App\ViewModels\Admin\StoryAdminDetailViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;

$csrfToken = $viewModel->csrf;
$eventId = $viewModel->eventId;

$detailTitle = $viewModel->detailTitle;
$detailParagraphOne = $viewModel->detailParagraphOne;
$detailParagraphTwo = $viewModel->detailParagraphTwo;
$detailParagraphThree = $viewModel->detailParagraphThree;
$detailImageUrl = $viewModel->detailImageUrl;

$detailInfoLeftTitle = $viewModel->detailInfoLeftTitle;
$detailInfoLeftBody = $viewModel->detailInfoLeftBody;
$detailInfoLeftNote = $viewModel->detailInfoLeftNote;
$detailInfoRightTitle = $viewModel->detailInfoRightTitle;
$detailInfoRightBody = $viewModel->detailInfoRightBody;

$detailGalleryTitle = $viewModel->detailGalleryTitle;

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
            <h1 class="h3 mb-1">Story CMS — Detail Page</h1>
            <div class="text-secondary small">Admin only</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/events/stories/detail">View story detail</a>
            <a class="btn btn-outline-secondary btn-sm" href="/admin/story/homepage">Edit homepage</a>
        </div>
    </div>

    <h2 class="h5 mb-2 cms-section-title cms-title-explore">Detail Page Content</h2>
    <form method="post" action="/admin/story" class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit"
        enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="event_id" value="<?= (int)$eventId ?>">
        <input type="hidden" name="form_mode" value="detail_content">
        <input type="hidden" name="return_to" value="/admin/story/detailpage/<?= (int)$eventId ?>">

        <div class="row g-3 cms-section cms-sec-explore">
            <div class="col-md-8">
                <label class="form-label">Hero title</label>
                <input class="form-control" name="detail_title" value="<?= escapeNullableText($detailTitle) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Upload hero image</label>
                <input class="form-control" type="file" name="detail_image_file" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($detailImageUrl) ?></div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero paragraph 1</label>
                <textarea class="form-control" name="detail_paragraph_one"
                    rows="4"><?= escapeNullableText($detailParagraphOne) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero paragraph 2</label>
                <textarea class="form-control" name="detail_paragraph_two"
                    rows="4"><?= escapeNullableText($detailParagraphTwo) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero paragraph 3</label>
                <textarea class="form-control" name="detail_paragraph_three"
                    rows="4"><?= escapeNullableText($detailParagraphThree) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Left info title</label>
                <input class="form-control" name="detail_info_left_title"
                    value="<?= escapeNullableText($detailInfoLeftTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Right info title</label>
                <input class="form-control" name="detail_info_right_title"
                    value="<?= escapeNullableText($detailInfoRightTitle) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Left info body</label>
                <textarea class="form-control" name="detail_info_left_body"
                    rows="6"><?= escapeNullableText($detailInfoLeftBody) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Right info body</label>
                <textarea class="form-control" name="detail_info_right_body"
                    rows="6"><?= escapeNullableText($detailInfoRightBody) ?></textarea>
            </div>

            <div class="col-md-12">
                <label class="form-label">Left info note</label>
                <input class="form-control" name="detail_info_left_note"
                    value="<?= escapeNullableText($detailInfoLeftNote) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Gallery title</label>
                <input class="form-control" name="detail_gallery_title"
                    value="<?= escapeNullableText($detailGalleryTitle) ?>">
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Detail Content</button>
            </div>
        </div>
    </form>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>