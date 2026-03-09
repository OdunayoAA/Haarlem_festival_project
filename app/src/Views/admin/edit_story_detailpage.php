<?php

/** @var \App\ViewModels\Admin\StoryAdminDetailViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;

$csrfToken = $viewModel->csrf;
$eventId = $viewModel->eventId;
$detailEventOptions = $viewModel->eventOptions;

$detailTitle = $viewModel->detailTitle;
$detailBackLabel = $viewModel->detailBackLabel;
$detailBackHref = $viewModel->detailBackHref;
$detailParagraphOne = $viewModel->detailParagraphOne;
$detailParagraphTwo = $viewModel->detailParagraphTwo;
$detailParagraphThree = $viewModel->detailParagraphThree;
$detailImageUrl = $viewModel->detailImageUrl;
$detailImageCaption = $viewModel->detailImageCaption;
$detailReserveLabel = $viewModel->detailReserveLabel;
$detailReserveHref = $viewModel->detailReserveHref;

$detailInfoLeftTitle = $viewModel->detailInfoLeftTitle;
$detailInfoLeftBody = $viewModel->detailInfoLeftBody;
$detailInfoLeftNote = $viewModel->detailInfoLeftNote;
$detailInfoRightTitle = $viewModel->detailInfoRightTitle;
$detailInfoRightBody = $viewModel->detailInfoRightBody;

$detailHighlightsTitle = $viewModel->detailHighlightsTitle;
$detailHighlightCard1Title = $viewModel->detailHighlightCard1Title;
$detailHighlightCard1Body = $viewModel->detailHighlightCard1Body;
$detailHighlightCard1Image = $viewModel->detailHighlightCard1Image;
$detailHighlightCard2Title = $viewModel->detailHighlightCard2Title;
$detailHighlightCard2Body = $viewModel->detailHighlightCard2Body;
$detailHighlightCard2Image = $viewModel->detailHighlightCard2Image;
$detailHighlightCard3Title = $viewModel->detailHighlightCard3Title;
$detailHighlightCard3Body = $viewModel->detailHighlightCard3Body;
$detailHighlightCard3Image = $viewModel->detailHighlightCard3Image;

$detailMediaLeftTitle = $viewModel->detailMediaLeftTitle;
$detailMediaLeftImage = $viewModel->detailMediaLeftImage;
$detailPreviewTitle = $viewModel->detailPreviewTitle;
$detailPreviewMeta = $viewModel->detailPreviewMeta;
$detailPreviewTipPrimary = $viewModel->detailPreviewTipPrimary;
$detailPreviewTipSecondary = $viewModel->detailPreviewTipSecondary;
$detailMediaRightTitle = $viewModel->detailMediaRightTitle;
$detailMediaRightImage = $viewModel->detailMediaRightImage;
$detailScheduleIntro = $viewModel->detailScheduleIntro;
$detailScheduleDay = $viewModel->detailScheduleDay;
$detailScheduleTime = $viewModel->detailScheduleTime;
$detailScheduleShow = $viewModel->detailScheduleShow;
$detailScheduleLang = $viewModel->detailScheduleLang;
$detailSchedulePrice = $viewModel->detailSchedulePrice;
$detailScheduleNote = $viewModel->detailScheduleNote;

$detailGalleryTitle = $viewModel->detailGalleryTitle;
$detailGalleryImage1Caption = $viewModel->detailGalleryImage1Caption;
$detailGalleryImage2Caption = $viewModel->detailGalleryImage2Caption;
$detailGalleryImage3Caption = $viewModel->detailGalleryImage3Caption;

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
        <div class="d-flex align-items-center gap-2">
            <label for="story-detail-event-select" class="small text-secondary mb-0">Select Story Event</label>
            <select id="story-detail-event-select" class="form-select form-select-sm" style="min-width: 280px;">
                <?php foreach ($detailEventOptions as $detailEventOption): ?>
                    <option value="<?= (int)($detailEventOption['id'] ?? 0) ?>" <?= (int)($detailEventOption['id'] ?? 0) === (int)$eventId ? 'selected' : '' ?>>
                        <?= escapeNullableText((string)($detailEventOption['title'] ?? '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/stories">View story page</a>
            <a class="btn btn-outline-secondary btn-sm" href="/admin/story/homepage">Edit homepage</a>
        </div>
    </div>

    <h2 class="h5 mb-2 cms-section-title cms-title-explore">Detail Page Content</h2>
    <form method="post" action="/admin/story" class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="event_id" value="<?= (int)$eventId ?>">
        <input type="hidden" name="form_mode" value="detail_content">
        <input type="hidden" name="return_to" value="/admin/story/detailpage/<?= (int)$eventId ?>">
        <input type="hidden" name="detail_current_image" value="<?= escapeNullableText($detailImageUrl) ?>">
        <input type="hidden" name="detail_highlight_1_current_image" value="<?= escapeNullableText($detailHighlightCard1Image) ?>">
        <input type="hidden" name="detail_highlight_2_current_image" value="<?= escapeNullableText($detailHighlightCard2Image) ?>">
        <input type="hidden" name="detail_highlight_3_current_image" value="<?= escapeNullableText($detailHighlightCard3Image) ?>">

        <div class="row g-3 cms-section cms-sec-explore">
            <div class="col-md-6">
                <label class="form-label">Back label</label>
                <input class="form-control" name="detail_back_label" value="<?= escapeNullableText($detailBackLabel) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Back href</label>
                <input class="form-control" name="detail_back_href" value="<?= escapeNullableText($detailBackHref) ?>">
            </div>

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
                <label class="form-label">Hero image caption</label>
                <input class="form-control" name="detail_image_caption" value="<?= escapeNullableText($detailImageCaption) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Reserve button label</label>
                <input class="form-control" name="detail_reserve_label" value="<?= escapeNullableText($detailReserveLabel) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Reserve button href</label>
                <input class="form-control" name="detail_reserve_href" value="<?= escapeNullableText($detailReserveHref) ?>">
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

            <div class="col-md-12">
                <label class="form-label">Highlights title</label>
                <input class="form-control" name="detail_highlights_title"
                    value="<?= escapeNullableText($detailHighlightsTitle) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Highlight card 1 title</label>
                <input class="form-control" name="detail_highlight_1_title" value="<?= escapeNullableText($detailHighlightCard1Title) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 1 body</label>
                <textarea class="form-control" name="detail_highlight_1_body" rows="3"><?= escapeNullableText($detailHighlightCard1Body) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 1 image</label>
                <input class="form-control" type="file" name="detail_highlight_1_image_file" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($detailHighlightCard1Image) ?></div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Highlight card 2 title</label>
                <input class="form-control" name="detail_highlight_2_title" value="<?= escapeNullableText($detailHighlightCard2Title) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 2 body</label>
                <textarea class="form-control" name="detail_highlight_2_body" rows="3"><?= escapeNullableText($detailHighlightCard2Body) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 2 image</label>
                <input class="form-control" type="file" name="detail_highlight_2_image_file" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($detailHighlightCard2Image) ?></div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Highlight card 3 title</label>
                <input class="form-control" name="detail_highlight_3_title" value="<?= escapeNullableText($detailHighlightCard3Title) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 3 body</label>
                <textarea class="form-control" name="detail_highlight_3_body" rows="3"><?= escapeNullableText($detailHighlightCard3Body) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Highlight card 3 image</label>
                <input class="form-control" type="file" name="detail_highlight_3_image_file" accept="image/*">
                <div class="form-text">Current: <?= escapeNullableText($detailHighlightCard3Image) ?></div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Media left title</label>
                <input class="form-control" name="detail_media_left_title" value="<?= escapeNullableText($detailMediaLeftTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Media left image URL</label>
                <input class="form-control" name="detail_media_left_image" value="<?= escapeNullableText($detailMediaLeftImage) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Preview title</label>
                <input class="form-control" name="detail_preview_title" value="<?= escapeNullableText($detailPreviewTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview meta</label>
                <input class="form-control" name="detail_preview_meta" value="<?= escapeNullableText($detailPreviewMeta) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Preview tip title</label>
                <input class="form-control" name="detail_preview_tip_primary" value="<?= escapeNullableText($detailPreviewTipPrimary) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview tip body</label>
                <input class="form-control" name="detail_preview_tip_secondary" value="<?= escapeNullableText($detailPreviewTipSecondary) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Media right title</label>
                <input class="form-control" name="detail_media_right_title" value="<?= escapeNullableText($detailMediaRightTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Media right image URL</label>
                <input class="form-control" name="detail_media_right_image" value="<?= escapeNullableText($detailMediaRightImage) ?>">
            </div>

            <div class="col-md-12">
                <label class="form-label">Schedule intro</label>
                <input class="form-control" name="detail_schedule_intro" value="<?= escapeNullableText($detailScheduleIntro) ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Schedule day</label>
                <input class="form-control" name="detail_schedule_day" value="<?= escapeNullableText($detailScheduleDay) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule time</label>
                <input class="form-control" name="detail_schedule_time" value="<?= escapeNullableText($detailScheduleTime) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Schedule show</label>
                <input class="form-control" name="detail_schedule_show" value="<?= escapeNullableText($detailScheduleShow) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule lang</label>
                <input class="form-control" name="detail_schedule_lang" value="<?= escapeNullableText($detailScheduleLang) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule price</label>
                <input class="form-control" name="detail_schedule_price" value="<?= escapeNullableText($detailSchedulePrice) ?>">
            </div>

            <div class="col-md-12">
                <label class="form-label">Schedule note</label>
                <textarea class="form-control" name="detail_schedule_note" rows="3"><?= escapeNullableText($detailScheduleNote) ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Gallery title</label>
                <input class="form-control" name="detail_gallery_title"
                    value="<?= escapeNullableText($detailGalleryTitle) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Gallery image 1 caption</label>
                <input class="form-control" name="detail_gallery_image_1_caption"
                    value="<?= escapeNullableText($detailGalleryImage1Caption) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Gallery image 2 caption</label>
                <input class="form-control" name="detail_gallery_image_2_caption"
                    value="<?= escapeNullableText($detailGalleryImage2Caption) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Gallery image 3 caption</label>
                <input class="form-control" name="detail_gallery_image_3_caption"
                    value="<?= escapeNullableText($detailGalleryImage3Caption) ?>">
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Detail Content</button>
            </div>
        </div>
    </form>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var select = document.getElementById('story-detail-event-select');
        if (!select) {
            return;
        }

        select.addEventListener('change', function() {
            var nextEventId = parseInt(select.value, 10);
            if (!Number.isNaN(nextEventId) && nextEventId > 0) {
                window.location.href = '/admin/story/detailpage/' + nextEventId;
            }
        });
    });
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>