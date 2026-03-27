<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Dance Artist Basics</h2>
            <p class="text-muted mb-0">Manage the shared artist record, image, and linked sessions that feed the Dance landing and detail pages.</p>
        </div>

        <input type="hidden" name="current_image_url" value="<?= htmlspecialchars($viewModel->imageUrl) ?>">

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label for="name" class="form-label">Artist Name</label>
                <input type="text" class="form-control <?= $viewModel->nameError !== '' ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= htmlspecialchars($viewModel->name) ?>">
                <?php if ($viewModel->nameError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->nameError) ?></div>
                <?php endif; ?>
                <div class="form-text">The CMS derives the public artist slug automatically from the artist name.</div>
            </div>

            <div class="col-12 col-lg-6">
                <label for="type" class="form-label">Artist Type</label>
                <select class="form-select <?= $viewModel->typeError !== '' ? 'is-invalid' : '' ?>" id="type" name="type">
                    <?php foreach ($viewModel->typeOptions as $option): ?>
                    <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($viewModel->typeError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->typeError) ?></div>
                <?php endif; ?>
                <div class="form-text">Choose the Dance artist type from the shared enum-backed list.</div>
            </div>

            <div class="col-12">
                <label for="short_description" class="form-label">Short Description</label>
                <textarea class="form-control" id="short_description" name="short_description" rows="4" data-cms-text><?= htmlspecialchars($viewModel->shortDescription) ?></textarea>
                <div class="form-text">This description feeds artist overview cards and artist detail content.</div>
            </div>

            <div class="col-12 col-lg-4">
                <label for="image_upload" class="form-label">Artist Image</label>
                <?php if ($viewModel->imageUrl !== ''): ?>
                <div class="mb-2 rounded border p-2 bg-light">
                    <div class="small text-muted mb-2">Current artist image</div>
                    <img src="<?= htmlspecialchars($viewModel->imageUrl) ?>" alt="Current artist image" class="img-fluid rounded mb-2">
                    <div class="small text-break"><?= htmlspecialchars($viewModel->imageUrl) ?></div>
                </div>
                <?php endif; ?>
                <input type="file" class="form-control <?= $viewModel->imageError !== '' ? 'is-invalid' : '' ?>" id="image_upload" name="image_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                <?php if ($viewModel->imageError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($viewModel->imageError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label class="form-label d-block">Linked Sessions</label>
                <div class="form-text mb-2">Attach this artist to the real shared sessions that should feature them.</div>
                <?php if ($viewModel->sessionGroups === []): ?>
                <div class="alert alert-secondary mb-0">No sessions exist yet. Create event sessions first, then come back to link the artist.</div>
                <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($viewModel->sessionGroups as $group): ?>
                    <div class="col-12 col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <h3 class="h6 mb-3"><?= htmlspecialchars($group->eventTypeLabel) ?></h3>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($group->options as $option): ?>
                                <label class="form-check border rounded px-3 py-2 d-flex gap-2 align-items-start">
                                    <input class="form-check-input mt-1" type="checkbox" name="session_ids[]" value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'checked' : '' ?>>
                                    <span class="form-check-label">
                                        <strong class="d-block"><?= htmlspecialchars($option->eventTitle) ?></strong>
                                        <span class="small text-muted"><?= htmlspecialchars($option->sessionLabel) ?></span>
                                    </span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
