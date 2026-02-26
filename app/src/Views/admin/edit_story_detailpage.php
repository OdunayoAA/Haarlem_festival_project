<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;

$csrfToken = $viewModel->csrf;
$detailHighlights = $viewModel->detailHighlightCards();
$detailGalleryImages = $viewModel->detailGalleryImages();
$detailHighlightRows = max(3, count($detailHighlights) + 1);
$detailGalleryRows = max(3, count($detailGalleryImages));

$detailBackLabel = $viewModel->text('detail_top', 'back_label', 'Back');
$detailBackHref = $viewModel->text('detail_top', 'back_href', '/events/stories');
$detailTitle = $viewModel->text('detail_top', 'title', 'Winnie the Pooh – Hundred Acre Tales');
$detailParagraphOne = $viewModel->text('detail_top', 'paragraph_one', "Winnie the Pooh brings a beloved classic to Haarlem: A.A. Milne's gentle bear from the Hundred Acre Wood. With Christopher Robin by, the woods feel safe and full of wonder.");
$detailParagraphTwo = $viewModel->text('detail_top', 'paragraph_two', 'In this family performance, Pooh, Piglet, Eeyore and Tigger guide the audience through small adventures full of warmth, simple humor and honey-sweet surprises.');
$detailParagraphThree = $viewModel->text('detail_top', 'paragraph_three', 'Children follow the playful voices, songs and cozy moments, while adults notice the quiet themes of friendship, patience and finding courage in everyday worries.');
$detailImageUrl = $viewModel->text('detail_top', 'image_url', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1500&q=80');
$detailImageCaption = $viewModel->text('detail_top', 'image_caption', 'Pooh performing');
$detailReserveLabel = $viewModel->text('detail_top', 'reserve_label', 'Reserve your seat');
$detailReserveHref = $viewModel->text('detail_top', 'reserve_href', '/events/stories');

$detailInfoLeftTitle = $viewModel->text('detail_info_left', 'title', 'Tickets & More Informations');
$detailInfoLeftBody = $viewModel->text('detail_info_left', 'body', "Language: Dutch\nTicket price: €6 per person.");
$detailInfoLeftNote = $viewModel->text('detail_info_left', 'note', 'Reservation is recommended choose a time slot in the schedule below.');
$detailInfoRightTitle = $viewModel->text('detail_info_right', 'title', 'Career Highlights');
$detailInfoRightBody = $viewModel->text('detail_info_right', 'body', "Debuted in Milne's Winnie-the-Pooh (1926) and quickly became a beloved classic of children's literature.");

$detailHighlightsTitle = $viewModel->text('detail_general', 'highlights_title', 'Story Highlights');
$detailMediaLeftImage = $viewModel->text('detail_media', 'left_image_url', 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1200&q=80');
$detailMediaLeftCaption = $viewModel->text('detail_media', 'left_image_caption', 'Listen to a preview from previous show');
$detailMediaRightImage = $viewModel->text('detail_media', 'right_image_url', 'https://images.unsplash.com/photo-1516307365426-bea591f05011?auto=format&fit=crop&w=1200&q=80');
$detailMediaRightCaption = $viewModel->text('detail_media', 'right_image_caption', 'Schedule during the festival');
$detailPreviewTitle = $viewModel->text('detail_media', 'preview_title', 'Winnie De Pooh ground breaking Performance');
$detailPreviewMeta = $viewModel->text('detail_media', 'preview_meta', '30 seconds • Family-friendly • Great for first-time listeners');
$detailPreviewTipPrimary = $viewModel->text('detail_media', 'preview_tip_primary', 'Ready to book?');
$detailPreviewTipSecondary = $viewModel->text('detail_media', 'preview_tip_secondary', 'Open the schedule and reserve seats for your preferred language.');
$detailScheduleIntro = $viewModel->text('detail_media', 'schedule_intro', 'Winnie de Pooh (4+) • Verhalenhuis Haarlem • Dutch (NL) • €6');
$detailScheduleDay = $viewModel->text('detail_media', 'schedule_day', 'THU');
$detailScheduleTime = $viewModel->text('detail_media', 'schedule_time', '16:00–17:00');
$detailScheduleShow = $viewModel->text('detail_media', 'schedule_show', 'Winnie de Pooh (4+) — Verhalenhuis');
$detailScheduleLang = $viewModel->text('detail_media', 'schedule_lang', 'NL');
$detailSchedulePrice = $viewModel->text('detail_media', 'schedule_price', '€6 p.p');
$detailScheduleNote = $viewModel->text('detail_media', 'schedule_note', "This performance is designed for families: toddlers, school-age children and adults can enjoy it together.\nStories are lively but not scary; if your child is around 5 years or older they'll follow everything easily.");
$detailGalleryTitle = $viewModel->text('detail_general', 'gallery_title', 'Gallery');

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
        <input type="hidden" name="form_mode" value="detail_content">
        <input type="hidden" name="return_to" value="/admin/story/detailpage">

        <div class="row g-3 cms-section cms-sec-explore">
            <div class="col-md-3">
                <label class="form-label">Back label</label>
                <input class="form-control" name="detail_back_label"
                    value="<?= escapeNullableText($detailBackLabel) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Back href</label>
                <input class="form-control" name="detail_back_href" value="<?= escapeNullableText($detailBackHref) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero title</label>
                <input class="form-control" name="detail_title" value="<?= escapeNullableText($detailTitle) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero image URL</label>
                <input class="form-control" name="detail_image_url" value="<?= escapeNullableText($detailImageUrl) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload hero image</label>
                <input class="form-control" type="file" name="detail_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero image caption</label>
                <input class="form-control" name="detail_image_caption"
                    value="<?= escapeNullableText($detailImageCaption) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Reserve label</label>
                <input class="form-control" name="detail_reserve_label"
                    value="<?= escapeNullableText($detailReserveLabel) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Reserve href</label>
                <input class="form-control" name="detail_reserve_href"
                    value="<?= escapeNullableText($detailReserveHref) ?>">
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
                <label class="form-label">Highlights title</label>
                <input class="form-control" name="detail_highlights_title"
                    value="<?= escapeNullableText($detailHighlightsTitle) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media left image URL</label>
                <input class="form-control" name="detail_media_left_image"
                    value="<?= escapeNullableText($detailMediaLeftImage) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload media left image</label>
                <input class="form-control" type="file" name="detail_media_left_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media left caption</label>
                <input class="form-control" name="detail_media_left_caption"
                    value="<?= escapeNullableText($detailMediaLeftCaption) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Media right image URL</label>
                <input class="form-control" name="detail_media_right_image"
                    value="<?= escapeNullableText($detailMediaRightImage) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload media right image</label>
                <input class="form-control" type="file" name="detail_media_right_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media right caption</label>
                <input class="form-control" name="detail_media_right_caption"
                    value="<?= escapeNullableText($detailMediaRightCaption) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Preview title</label>
                <input class="form-control" name="detail_preview_title"
                    value="<?= escapeNullableText($detailPreviewTitle) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview meta</label>
                <input class="form-control" name="detail_preview_meta"
                    value="<?= escapeNullableText($detailPreviewMeta) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview tip heading</label>
                <input class="form-control" name="detail_preview_tip_primary"
                    value="<?= escapeNullableText($detailPreviewTipPrimary) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview tip body</label>
                <input class="form-control" name="detail_preview_tip_secondary"
                    value="<?= escapeNullableText($detailPreviewTipSecondary) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Schedule intro</label>
                <input class="form-control" name="detail_schedule_intro"
                    value="<?= escapeNullableText($detailScheduleIntro) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule day</label>
                <input class="form-control" name="detail_schedule_day"
                    value="<?= escapeNullableText($detailScheduleDay) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule time</label>
                <input class="form-control" name="detail_schedule_time"
                    value="<?= escapeNullableText($detailScheduleTime) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule lang</label>
                <input class="form-control" name="detail_schedule_lang"
                    value="<?= escapeNullableText($detailScheduleLang) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Schedule show</label>
                <input class="form-control" name="detail_schedule_show"
                    value="<?= escapeNullableText($detailScheduleShow) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Schedule price</label>
                <input class="form-control" name="detail_schedule_price"
                    value="<?= escapeNullableText($detailSchedulePrice) ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Schedule note</label>
                <textarea class="form-control" name="detail_schedule_note"
                    rows="3"><?= escapeNullableText($detailScheduleNote) ?></textarea>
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

    <h2 class="h5 mb-2 cms-section-title cms-title-history">Detail Highlights Manager</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="detail_highlights">
        <input type="hidden" name="return_to" value="/admin/story/detailpage">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="fw-semibold">Highlight cards</div>
            <span class="small text-secondary">Cards under “Story Highlights” on detail page</span>
        </div>

        <div class="cms-section cms-sec-history">
            <div class="row g-3">
                <?php for ($detailIndex = 0; $detailIndex < $detailHighlightRows; $detailIndex++): ?>
                    <?php $detailCard = $detailHighlights[$detailIndex] ?? ['title' => '', 'body' => '', 'image' => '']; ?>
                    <div class="col-12">
                        <div class="border rounded-3 p-3">
                            <div class="fw-semibold mb-3">Highlight #<?= $detailIndex + 1 ?></div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Title</label>
                                    <input class="form-control" name="detail_highlight_title[]"
                                        value="<?= escapeNullableText((string)($detailCard['title'] ?? '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Image URL</label>
                                    <input class="form-control" name="detail_highlight_image[]"
                                        value="<?= escapeNullableText((string)($detailCard['image'] ?? '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Upload image</label>
                                    <input class="form-control" type="file" name="detail_highlight_image_file[]"
                                        accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Body</label>
                                    <textarea class="form-control" name="detail_highlight_body[]"
                                        rows="3"><?= escapeNullableText((string)($detailCard['body'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>

                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Save Detail Highlights</button>
                </div>
            </div>
        </div>
    </form>

    <h2 class="h5 mb-2 cms-section-title cms-title-stories">Detail Gallery Manager</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data"
        class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="detail_gallery">
        <input type="hidden" name="return_to" value="/admin/story/detailpage">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="fw-semibold">Gallery images</div>
            <span class="small text-secondary">Three images used in gallery section</span>
        </div>

        <div class="cms-section cms-sec-stories">
            <div class="row g-3">
                <?php for ($galleryIndex = 0; $galleryIndex < $detailGalleryRows; $galleryIndex++): ?>
                    <?php $galleryItem = $detailGalleryImages[$galleryIndex] ?? ['image' => '', 'caption' => '']; ?>
                    <div class="col-12">
                        <div class="border rounded-3 p-3">
                            <div class="fw-semibold mb-3">Gallery Image #<?= $galleryIndex + 1 ?></div>

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Image URL</label>
                                    <input class="form-control" name="detail_gallery_image[]"
                                        value="<?= escapeNullableText((string)($galleryItem['image'] ?? '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Upload image</label>
                                    <input class="form-control" type="file" name="detail_gallery_image_file[]"
                                        accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Caption</label>
                                    <input class="form-control" name="detail_gallery_caption[]"
                                        value="<?= escapeNullableText((string)($galleryItem['caption'] ?? '')) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>

                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Save Detail Gallery</button>
                </div>
            </div>
        </div>
    </form>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>