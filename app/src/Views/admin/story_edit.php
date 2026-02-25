<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$title = $vm->title;
$css = $vm->css;

$sections = $vm->sections;
$csrf = $vm->csrf;
$storyCards = $vm->storyCards();
$minimumRows = max(6, count($storyCards) + 2);
$detailHighlights = $vm->detailHighlightCards();
$detailGalleryImages = $vm->detailGalleryImages();
$detailHighlightRows = max(3, count($detailHighlights) + 1);
$detailGalleryRows = max(3, count($detailGalleryImages));

$detailBackLabel = $vm->text('detail_top', 'back_label', 'Back');
$detailBackHref = $vm->text('detail_top', 'back_href', '/events/stories');
$detailTitle = $vm->text('detail_top', 'title', 'Winnie the Pooh – Hundred Acre Tales');
$detailParagraphOne = $vm->text('detail_top', 'paragraph_one', "Winnie the Pooh brings a beloved classic to Haarlem: A.A. Milne's gentle bear from the Hundred Acre Wood. With Christopher Robin by, the woods feel safe and full of wonder.");
$detailParagraphTwo = $vm->text('detail_top', 'paragraph_two', 'In this family performance, Pooh, Piglet, Eeyore and Tigger guide the audience through small adventures full of warmth, simple humor and honey-sweet surprises.');
$detailParagraphThree = $vm->text('detail_top', 'paragraph_three', 'Children follow the playful voices, songs and cozy moments, while adults notice the quiet themes of friendship, patience and finding courage in everyday worries.');
$detailImageUrl = $vm->text('detail_top', 'image_url', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1500&q=80');
$detailImageCaption = $vm->text('detail_top', 'image_caption', 'Pooh performing');
$detailReserveLabel = $vm->text('detail_top', 'reserve_label', 'Reserve your seat');
$detailReserveHref = $vm->text('detail_top', 'reserve_href', '/events/stories');

$detailInfoLeftTitle = $vm->text('detail_info_left', 'title', 'Tickets & More Informations');
$detailInfoLeftBody = $vm->text('detail_info_left', 'body', "Language: Dutch\nTicket price: €6 per person.");
$detailInfoLeftNote = $vm->text('detail_info_left', 'note', 'Reservation is recommended choose a time slot in the schedule below.');
$detailInfoRightTitle = $vm->text('detail_info_right', 'title', 'Career Highlights');
$detailInfoRightBody = $vm->text('detail_info_right', 'body', "Debuted in Milne's Winnie-the-Pooh (1926) and quickly became a beloved classic of children's literature.");

$detailHighlightsTitle = $vm->text('detail_general', 'highlights_title', 'Story Highlights');
$detailMediaLeftImage = $vm->text('detail_media', 'left_image_url', 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1200&q=80');
$detailMediaLeftCaption = $vm->text('detail_media', 'left_image_caption', 'Listen to a preview from previous show');
$detailMediaRightImage = $vm->text('detail_media', 'right_image_url', 'https://images.unsplash.com/photo-1516307365426-bea591f05011?auto=format&fit=crop&w=1200&q=80');
$detailMediaRightCaption = $vm->text('detail_media', 'right_image_caption', 'Schedule during the festival');
$detailPreviewTitle = $vm->text('detail_media', 'preview_title', 'Winnie De Pooh ground breaking Performance');
$detailPreviewMeta = $vm->text('detail_media', 'preview_meta', '30 seconds • Family-friendly • Great for first-time listeners');
$detailPreviewTipPrimary = $vm->text('detail_media', 'preview_tip_primary', 'Ready to book?');
$detailPreviewTipSecondary = $vm->text('detail_media', 'preview_tip_secondary', 'Open the schedule and reserve seats for your preferred language.');
$detailScheduleIntro = $vm->text('detail_media', 'schedule_intro', 'Winnie de Pooh (4+) • Verhalenhuis Haarlem • Dutch (NL) • €6');
$detailScheduleDay = $vm->text('detail_media', 'schedule_day', 'THU');
$detailScheduleTime = $vm->text('detail_media', 'schedule_time', '16:00–17:00');
$detailScheduleShow = $vm->text('detail_media', 'schedule_show', 'Winnie de Pooh (4+) — Verhalenhuis');
$detailScheduleLang = $vm->text('detail_media', 'schedule_lang', 'NL');
$detailSchedulePrice = $vm->text('detail_media', 'schedule_price', '€6 p.p');
$detailScheduleNote = $vm->text('detail_media', 'schedule_note', "This performance is designed for families: toddlers, school-age children and adults can enjoy it together.\nStories are lively but not scary; if your child is around 5 years or older they'll follow everything easily.");
$detailGalleryTitle = $vm->text('detail_general', 'gallery_title', 'Gallery');

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4 flex-grow-1">
    <?php require __DIR__ . '/../shared/alerts.php'; ?>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-1">Story CMS</h1>
            <div class="text-secondary small">Admin only</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/events/stories">View story page</a>
            <a class="btn btn-outline-secondary btn-sm" href="/events/stories/detail">View story detail</a>
        </div>
    </div>

    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="form_mode" value="single_field">

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Section key</label>
                <input class="form-control" name="section_key" placeholder="hero" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Field key</label>
                <input class="form-control" name="field_key" placeholder="title" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Field label (optional)</label>
                <input class="form-control" name="field_label" placeholder="Hero title">
            </div>
            <div class="col-12">
                <label class="form-label">Field value</label>
                <textarea class="form-control" name="field_value" rows="4" required></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-dark" type="submit">Save Story Field</button>
            </div>
        </div>
    </form>

    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="form_mode" value="story_cards">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 mb-0">Story Cards Manager</h2>
            <span class="small text-secondary">Edit existing cards and add new ones</span>
        </div>

        <div class="row g-3">
            <?php for ($rowIndex = 0; $rowIndex < $minimumRows; $rowIndex++): ?>
                <?php $card = $storyCards[$rowIndex] ?? ['title' => '', 'meta' => '', 'price' => '', 'time' => '', 'location' => '', 'image' => '', 'href' => '/events/stories/detail']; ?>
                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <div class="fw-semibold mb-3">Card #<?= $rowIndex + 1 ?></div>

                        <input type="hidden" name="card_current_image[]"
                            value="<?= htmlspecialchars((string)($card['image'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Title</label>
                                <input class="form-control" name="card_title[]"
                                    value="<?= htmlspecialchars((string)($card['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Meta</label>
                                <input class="form-control" name="card_meta[]"
                                    value="<?= htmlspecialchars((string)($card['meta'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Price</label>
                                <input class="form-control" name="card_price[]"
                                    value="<?= htmlspecialchars((string)($card['price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Time</label>
                                <input class="form-control" name="card_time[]"
                                    value="<?= htmlspecialchars((string)($card['time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input class="form-control" name="card_location[]"
                                    value="<?= htmlspecialchars((string)($card['location'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Details link</label>
                                <input class="form-control" name="card_href[]"
                                    value="<?= htmlspecialchars((string)($card['href'] ?? '/events/stories/detail'), ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Upload image</label>
                                <input class="form-control" type="file" name="card_image[]" accept="image/*">
                                <?php if (!empty($card['image'])): ?>
                                    <div class="form-text">Current:
                                        <?= htmlspecialchars((string)$card['image'], ENT_QUOTES, 'UTF-8') ?></div>
                                <?php else: ?>
                                    <div class="form-text">No image set yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Story Cards</button>
            </div>
        </div>
    </form>

    <form method="post" action="/admin/story" class="card p-3 p-lg-4 shadow-sm mb-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="form_mode" value="detail_content">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 mb-0">Detail Page Content</h2>
            <span class="small text-secondary">Top section, info blocks, media and titles</span>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Back label</label>
                <input class="form-control" name="detail_back_label"
                    value="<?= htmlspecialchars($detailBackLabel, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Back href</label>
                <input class="form-control" name="detail_back_href"
                    value="<?= htmlspecialchars($detailBackHref, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero title</label>
                <input class="form-control" name="detail_title"
                    value="<?= htmlspecialchars($detailTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero image URL</label>
                <input class="form-control" name="detail_image_url"
                    value="<?= htmlspecialchars($detailImageUrl, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload hero image</label>
                <input class="form-control" type="file" name="detail_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero image caption</label>
                <input class="form-control" name="detail_image_caption"
                    value="<?= htmlspecialchars($detailImageCaption, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Reserve label</label>
                <input class="form-control" name="detail_reserve_label"
                    value="<?= htmlspecialchars($detailReserveLabel, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Reserve href</label>
                <input class="form-control" name="detail_reserve_href"
                    value="<?= htmlspecialchars($detailReserveHref, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Hero paragraph 1</label>
                <textarea class="form-control" name="detail_paragraph_one"
                    rows="4"><?= htmlspecialchars($detailParagraphOne, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero paragraph 2</label>
                <textarea class="form-control" name="detail_paragraph_two"
                    rows="4"><?= htmlspecialchars($detailParagraphTwo, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hero paragraph 3</label>
                <textarea class="form-control" name="detail_paragraph_three"
                    rows="4"><?= htmlspecialchars($detailParagraphThree, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Left info title</label>
                <input class="form-control" name="detail_info_left_title"
                    value="<?= htmlspecialchars($detailInfoLeftTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Right info title</label>
                <input class="form-control" name="detail_info_right_title"
                    value="<?= htmlspecialchars($detailInfoRightTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Left info body</label>
                <textarea class="form-control" name="detail_info_left_body"
                    rows="6"><?= htmlspecialchars($detailInfoLeftBody, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Right info body</label>
                <textarea class="form-control" name="detail_info_right_body"
                    rows="6"><?= htmlspecialchars($detailInfoRightBody, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="col-md-12">
                <label class="form-label">Left info note</label>
                <input class="form-control" name="detail_info_left_note"
                    value="<?= htmlspecialchars($detailInfoLeftNote, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Highlights title</label>
                <input class="form-control" name="detail_highlights_title"
                    value="<?= htmlspecialchars($detailHighlightsTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media left image URL</label>
                <input class="form-control" name="detail_media_left_image"
                    value="<?= htmlspecialchars($detailMediaLeftImage, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload media left image</label>
                <input class="form-control" type="file" name="detail_media_left_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media left caption</label>
                <input class="form-control" name="detail_media_left_caption"
                    value="<?= htmlspecialchars($detailMediaLeftCaption, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Media right image URL</label>
                <input class="form-control" name="detail_media_right_image"
                    value="<?= htmlspecialchars($detailMediaRightImage, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Upload media right image</label>
                <input class="form-control" type="file" name="detail_media_right_image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label">Media right caption</label>
                <input class="form-control" name="detail_media_right_caption"
                    value="<?= htmlspecialchars($detailMediaRightCaption, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Preview title</label>
                <input class="form-control" name="detail_preview_title"
                    value="<?= htmlspecialchars($detailPreviewTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview meta</label>
                <input class="form-control" name="detail_preview_meta"
                    value="<?= htmlspecialchars($detailPreviewMeta, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview tip heading</label>
                <input class="form-control" name="detail_preview_tip_primary"
                    value="<?= htmlspecialchars($detailPreviewTipPrimary, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Preview tip body</label>
                <input class="form-control" name="detail_preview_tip_secondary"
                    value="<?= htmlspecialchars($detailPreviewTipSecondary, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Schedule intro</label>
                <input class="form-control" name="detail_schedule_intro"
                    value="<?= htmlspecialchars($detailScheduleIntro, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule day</label>
                <input class="form-control" name="detail_schedule_day"
                    value="<?= htmlspecialchars($detailScheduleDay, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule time</label>
                <input class="form-control" name="detail_schedule_time"
                    value="<?= htmlspecialchars($detailScheduleTime, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Schedule lang</label>
                <input class="form-control" name="detail_schedule_lang"
                    value="<?= htmlspecialchars($detailScheduleLang, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Schedule show</label>
                <input class="form-control" name="detail_schedule_show"
                    value="<?= htmlspecialchars($detailScheduleShow, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Schedule price</label>
                <input class="form-control" name="detail_schedule_price"
                    value="<?= htmlspecialchars($detailSchedulePrice, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Schedule note</label>
                <textarea class="form-control" name="detail_schedule_note"
                    rows="3"><?= htmlspecialchars($detailScheduleNote, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Gallery title</label>
                <input class="form-control" name="detail_gallery_title"
                    value="<?= htmlspecialchars($detailGalleryTitle, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Detail Content</button>
            </div>
        </div>
    </form>

    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="form_mode" value="detail_highlights">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 mb-0">Detail Highlights Manager</h2>
            <span class="small text-secondary">Cards under “Story Highlights” on detail page</span>
        </div>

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
                                    value="<?= htmlspecialchars((string)($detailCard['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Image URL</label>
                                <input class="form-control" name="detail_highlight_image[]"
                                    value="<?= htmlspecialchars((string)($detailCard['image'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Upload image</label>
                                <input class="form-control" type="file" name="detail_highlight_image_file[]"
                                    accept="image/*">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Body</label>
                                <textarea class="form-control" name="detail_highlight_body[]"
                                    rows="3"><?= htmlspecialchars((string)($detailCard['body'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Detail Highlights</button>
            </div>
        </div>
    </form>

    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="form_mode" value="detail_gallery">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 mb-0">Detail Gallery Manager</h2>
            <span class="small text-secondary">Three images used in gallery section</span>
        </div>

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
                                    value="<?= htmlspecialchars((string)($galleryItem['image'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Upload image</label>
                                <input class="form-control" type="file" name="detail_gallery_image_file[]" accept="image/*">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Caption</label>
                                <input class="form-control" name="detail_gallery_caption[]"
                                    value="<?= htmlspecialchars((string)($galleryItem['caption'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Detail Gallery</button>
            </div>
        </div>
    </form>

    <div class="card p-3 p-lg-4 shadow-sm">
        <h2 class="h5 mb-3">Current Story Content</h2>

        <?php if (empty($sections)): ?>
            <div class="text-secondary">No sections configured yet.</div>
        <?php else: ?>
            <?php foreach ($sections as $sectionKey => $sectionData): ?>
                <div class="border rounded-3 p-3 mb-3">
                    <div class="fw-semibold mb-2">Section: <?= htmlspecialchars((string)$sectionKey, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <?php foreach (($sectionData['fields'] ?? []) as $fieldKey => $fieldValue): ?>
                        <div class="small mb-1">
                            <strong><?= htmlspecialchars((string)$fieldKey, ENT_QUOTES, 'UTF-8') ?>:</strong>
                            <?= nl2br(htmlspecialchars((string)($fieldValue ?? ''), ENT_QUOTES, 'UTF-8')) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>