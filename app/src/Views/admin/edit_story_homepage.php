<?php

/** @var \App\ViewModels\StoryViewModel $vm */

$viewModel = $vm;
$title = $viewModel->title;
$css = $viewModel->css;

$sections = $viewModel->sections;
$csrfToken = $viewModel->csrf;
$storyCards = $viewModel->storyCards();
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
            <a class="btn btn-outline-secondary btn-sm" href="/events/stories">View story page</a>
            <a class="btn btn-outline-secondary btn-sm" href="/admin/story/detailpage">Edit detail page</a>
        </div>
    </div>

    <h2 class="h5 mb-2 cms-section-title cms-title-hero">Quick Field Update</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="single_field">
        <input type="hidden" name="return_to" value="/admin/story/homepage">

        <div class="row g-3 cms-section cms-sec-hero">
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

    <h2 class="h5 mb-2 cms-section-title cms-title-intro">Story Cards Manager</h2>
    <form method="post" action="/admin/story" enctype="multipart/form-data" class="card p-3 p-lg-4 shadow-sm mb-4 cms-home-edit">
        <input type="hidden" name="csrf" value="<?= escapeHtml($csrfToken) ?>">
        <input type="hidden" name="form_mode" value="story_cards">
        <input type="hidden" name="return_to" value="/admin/story/homepage">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="fw-semibold">Story list overview</div>
            <span class="small text-secondary">Edit existing cards and add new ones</span>
        </div>

        <div class="cms-section cms-sec-intro">
            <div class="row g-3">
                <?php for ($rowIndex = 0; $rowIndex < $minimumRows; $rowIndex++): ?>
                    <?php $card = $storyCards[$rowIndex] ?? ['title' => '', 'meta' => '', 'price' => '', 'time' => '', 'location' => '', 'image' => '', 'href' => '/events/stories/detail']; ?>
                    <div class="col-12">
                        <div class="border rounded-3 p-3">
                            <div class="fw-semibold mb-3">Card #<?= $rowIndex + 1 ?></div>

                            <input type="hidden" name="card_current_image[]" value="<?= escapeNullableText((string)($card['image'] ?? '')) ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Title</label>
                                    <input class="form-control" name="card_title[]" value="<?= escapeNullableText((string)($card['title'] ?? '')) ?>">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Meta</label>
                                    <input class="form-control" name="card_meta[]" value="<?= escapeNullableText((string)($card['meta'] ?? '')) ?>">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Price</label>
                                    <input class="form-control" name="card_price[]" value="<?= escapeNullableText((string)($card['price'] ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Time</label>
                                    <input class="form-control" name="card_time[]" value="<?= escapeNullableText((string)($card['time'] ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <input class="form-control" name="card_location[]" value="<?= escapeNullableText((string)($card['location'] ?? '')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Details link</label>
                                    <input class="form-control" name="card_href[]" value="<?= escapeNullableText((string)($card['href'] ?? '/events/stories/detail')) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Upload image</label>
                                    <input class="form-control" type="file" name="card_image[]" accept="image/*">
                                    <?php if (!empty($card['image'])): ?>
                                        <div class="form-text">Current: <?= escapeNullableText((string)$card['image']) ?></div>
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
        </div>
    </form>

    <h2 class="h5 mb-2 cms-section-title cms-title-locations">Current Story Content</h2>
    <div class="card p-3 p-lg-4 shadow-sm cms-home-edit">
        <div class="cms-section cms-sec-locations">
            <h3 class="h6 mb-3">Current Story Content</h3>

            <?php if (empty($sections)): ?>
                <div class="text-secondary">No sections configured yet.</div>
            <?php else: ?>
                <?php foreach ($sections as $sectionKey => $sectionData): ?>
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="fw-semibold mb-2">Section: <?= escapeNullableText((string)$sectionKey) ?></div>
                        <?php foreach (($sectionData['fields'] ?? []) as $fieldKey => $fieldValue): ?>
                            <div class="small mb-1">
                                <strong><?= escapeNullableText((string)$fieldKey) ?>:</strong>
                                <?= nl2br(escapeNullableText((string)($fieldValue ?? ''))) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>