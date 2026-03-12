<?php 
require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php'; 
?>

<!--
<div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                  <h1 class="mb-1">Edit Section #<?= (int) $section->id ?></h1>
                  <p class="mb-0">
                        <strong>Type:</strong> <?= htmlspecialchars($section->sectionType) ?>
                  </p>
            </div>

            <a href="/admin/pages/<?= (int) $section->pageId ?>/sections" class="btn btn-outline-secondary">
                  Back to Sections
            </a>
      </div>

      <form method="post" action="/admin/sections/<?= (int) $section->id ?>/update">
            <?php //csrf_field(); ?>

            <input type="hidden" name="section_type"
                  value="<?= htmlspecialchars((string) ($inputs['section_type'] ?? '')) ?>">

            <?php if (isset($errors['section_type'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errors['section_type']) ?></div>
            <?php endif; ?>

            <?php
            $sectionType = $inputs['section_type'] ?? '';
        ?>

            <div class="mb-3">
                  <label for="sort_order" class="form-label">Sort Order</label>
                  <input type="number" class="form-control <?= isset($errors['sort_order']) ? 'is-invalid' : '' ?>"
                        id="sort_order" name="sort_order"
                        value="<?= htmlspecialchars((string) ($inputs['sort_order'] ?? 0)) ?>">
                  <?php if (isset($errors['sort_order'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['sort_order']) ?></div>
                  <?php endif; ?>
            </div>

            <div class="form-check form-switch mb-4">
                  <input class="form-check-input" type="checkbox" role="switch" id="is_visible" name="is_visible"
                        value="1" <?= ($inputs['is_visible'] ?? '0') === '1' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="is_visible">Visible</label>
            </div>

            <?php
            $showTitle = in_array($sectionType, [
                'hero_banner',
                'about_section',
                'artist_overview',
                'festival_passes',
                'event_meta',
                'event_description',
                'albums_highlights',
                'gallery',
            ], true);

            $showContent = in_array($sectionType, [
                'hero_banner',
                'about_section',
                'artist_overview',
                'festival_passes',
                'event_hero',
                'event_meta',
                'event_description',
                'albums_highlights',
                'gallery',
            ], true);

            $showImageUrl = in_array($sectionType, [
                'hero_banner',
                'about_section',
            ], true);

            $showButton = in_array($sectionType, [
                'hero_banner',
                'artist_overview',
                'event_hero',
                'event_meta',
            ], true);

            $showLabelText = in_array($sectionType, [
                'about_section',
            ], true);

            $showSubtitle = in_array($sectionType, [
                'hero_banner',
                'about_section',
                'festival_passes',
            ], true);
        ?>

            <?php if ($showLabelText): ?>
            <div class="mb-3">
                  <label for="label_text" class="form-label">Label Text</label>
                  <input type="text" class="form-control" id="label_text" name="label_text"
                        value="<?= htmlspecialchars((string) ($inputs['label_text'] ?? '')) ?>">
            </div>
            <?php endif; ?>

            <?php if ($showSubtitle): ?>
            <div class="mb-3">
                  <label for="subtitle" class="form-label">Subtitle</label>
                  <input type="text" class="form-control" id="subtitle" name="subtitle"
                        value="<?= htmlspecialchars((string) ($inputs['subtitle'] ?? '')) ?>">
            </div>
            <?php endif; ?>

            <?php if ($showTitle): ?>
            <div class="mb-3">
                  <label for="title" class="form-label">Title</label>
                  <input type="text" class="form-control" id="title" name="title"
                        value="<?= htmlspecialchars((string) ($inputs['title'] ?? '')) ?>">
            </div>
            <?php endif; ?>

            <?php if ($showContent): ?>
            <div class="mb-3">
                  <label for="content" class="form-label">Content</label>
                  <textarea class="form-control" id="content" name="content"
                        rows="8"><?= htmlspecialchars((string) ($inputs['content'] ?? '')) ?></textarea>
            </div>
            <?php endif; ?>

            <?php if ($showImageUrl): ?>
            <div class="mb-3">
                  <label for="image_url" class="form-label">Image URL</label>
                  <input type="text" class="form-control" id="image_url" name="image_url"
                        value="<?= htmlspecialchars((string) ($inputs['image_url'] ?? '')) ?>">
            </div>
            <?php endif; ?>

            <?php if ($showButton): ?>
            <div class="mb-3">
                  <label for="button_text" class="form-label">Button Text</label>
                  <input type="text" class="form-control" id="button_text" name="button_text"
                        value="<?= htmlspecialchars((string) ($inputs['button_text'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                  <label for="button_url" class="form-label">Button URL</label>
                  <input type="text" class="form-control" id="button_url" name="button_url"
                        value="<?= htmlspecialchars((string) ($inputs['button_url'] ?? '')) ?>">
            </div>
            <?php endif; ?>

            <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                  <a href="/admin/pages/<?= (int) $section->pageId ?>/sections" class="btn btn-outline-secondary">
                        Cancel
                  </a>
            </div>
      </form>
</div>
            -->

<?php
$sectionType = $inputs['section_type'] ?? '';

$showTitle = in_array($sectionType, [
    'hero_banner',
    'about_section',
    'artist_overview',
    'festival_passes',
    'event_meta',
    'event_description',
    'albums_highlights',
    'gallery',
], true);

$showContent = in_array($sectionType, [
    'hero_banner',
    'about_section',
    'artist_overview',
    'festival_passes',
    'event_hero',
    'event_meta',
    'event_description',
    'albums_highlights',
    'gallery',
], true);

$showImageUpload = in_array($sectionType, [
    'hero_banner',
    'about_section',
], true);

$showButton = in_array($sectionType, [
    'hero_banner',
    'artist_overview',
    'event_hero',
    'event_meta',
], true);

$showLabelText = in_array($sectionType, [
    'hero_banner',
    'about_section',
], true);

$showSubtitle = in_array($sectionType, [
    'about_section',
    'festival_passes',
], true);
?>

<div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                  <h1 class="mb-1">Edit Section #<?= (int)$section->id ?></h1>
                  <p class="mb-0">
                        <strong>Type:</strong> <?= htmlspecialchars($section->sectionType) ?>
                  </p>
            </div>

            <a href="/admin/pages/<?= (int)$section->pageId ?>/sections" class="btn btn-outline-secondary">
                  Back to Sections
            </a>
      </div>

      <form method="post" action="/admin/sections/<?= (int)$section->id ?>/update" enctype="multipart/form-data">
            <?php //csrf_field(); ?>

            <input type="hidden" name="section_type"
                  value="<?= htmlspecialchars((string)($inputs['section_type'] ?? '')) ?>">
            <input type="hidden" name="existing_image_url"
                  value="<?= htmlspecialchars((string)($inputs['image_url'] ?? '')) ?>">

            <?php if (isset($errors['section_type'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errors['section_type']) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                  <label for="sort_order" class="form-label">Sort Order</label>
                  <input type="number" class="form-control <?= isset($errors['sort_order']) ? 'is-invalid' : '' ?>"
                        id="sort_order" name="sort_order"
                        value="<?= htmlspecialchars((string)($inputs['sort_order'] ?? 0)) ?>">
                  <?php if (isset($errors['sort_order'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['sort_order']) ?></div>
                  <?php endif; ?>
            </div>

            <div class="form-check form-switch mb-4">
                  <input class="form-check-input" type="checkbox" role="switch" id="is_visible" name="is_visible"
                        value="1" <?= ($inputs['is_visible'] ?? '0') === '1' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="is_visible">Visible</label>
            </div>

            <?php if ($showLabelText): ?>
            <div class="mb-3">
                  <label for="label_text" class="form-label">Label Text</label>
                  <input type="text" class="form-control <?= isset($errors['label_text']) ? 'is-invalid' : '' ?>"
                        id="label_text" name="label_text"
                        value="<?= htmlspecialchars((string)($inputs['label_text'] ?? '')) ?>">
                  <?php if (isset($errors['label_text'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['label_text']) ?></div>
                  <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($showSubtitle): ?>
            <div class="mb-3">
                  <label for="subtitle" class="form-label">Subtitle</label>
                  <input type="text" class="form-control <?= isset($errors['subtitle']) ? 'is-invalid' : '' ?>"
                        id="subtitle" name="subtitle"
                        value="<?= htmlspecialchars((string)($inputs['subtitle'] ?? '')) ?>">
                  <?php if (isset($errors['subtitle'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['subtitle']) ?></div>
                  <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($showTitle): ?>
            <div class="mb-3">
                  <label for="title" class="form-label">Title</label>
                  <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title"
                        name="title" value="<?= htmlspecialchars((string)($inputs['title'] ?? '')) ?>">
                  <?php if (isset($errors['title'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
                  <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($showContent): ?>
            <div class="mb-3">
                  <label for="content" class="form-label">Content</label>
                  <textarea class="form-control" id="content" name="content"
                        rows="8"><?= htmlspecialchars((string)($inputs['content'] ?? '')) ?></textarea>
            </div>
            <?php endif; ?>

            <?php if ($showImageUpload): ?>
            <div class="mb-3">
                  <label class="form-label">Current Image</label>
                  <div class="mb-2">
                        <?php if (!empty($inputs['image_url'])): ?>
                        <div class="small text-muted mb-2"><?= htmlspecialchars($inputs['image_url']) ?></div>
                        <img src="/assets/jazz/<?= htmlspecialchars((string)$inputs['image_url']) ?>"
                              alt="Current section image" style="max-width: 240px; border-radius: 12px;">
                        <?php else: ?>
                        <div class="text-muted">No image selected.</div>
                        <?php endif; ?>
                  </div>

                  <label for="image_file" class="form-label">Upload New Image</label>
                  <input type="file" class="form-control <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>"
                        id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.svg">
                  <?php if (isset($errors['image_file'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['image_file']) ?></div>
                  <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($showButton): ?>
            <div class="mb-3">
                  <label for="button_text" class="form-label">Button Text</label>
                  <input type="text" class="form-control <?= isset($errors['button_text']) ? 'is-invalid' : '' ?>"
                        id="button_text" name="button_text"
                        value="<?= htmlspecialchars((string)($inputs['button_text'] ?? '')) ?>">
                  <?php if (isset($errors['button_text'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['button_text']) ?></div>
                  <?php endif; ?>
            </div>

            <div class="mb-3">
                  <label for="button_url" class="form-label">Button URL</label>
                  <input type="text" class="form-control <?= isset($errors['button_url']) ? 'is-invalid' : '' ?>"
                        id="button_url" name="button_url"
                        value="<?= htmlspecialchars((string)($inputs['button_url'] ?? '')) ?>">
                  <?php if (isset($errors['button_url'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($errors['button_url']) ?></div>
                  <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                  <a href="/admin/pages/<?= (int)$section->pageId ?>/sections" class="btn btn-outline-secondary">
                        Cancel
                  </a>
            </div>
      </form>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>