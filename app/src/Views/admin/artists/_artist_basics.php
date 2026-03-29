<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Dance Artist Basics</h2>
            <p class="text-muted mb-0">Manage the shared dance artist record and the public artist card content. Event schedules and prices stay in the event CMS flow.</p>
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
                <div class="form-text">Choose the dance-related performer type used by the dance artist CMS.</div>
            </div>

            <div class="col-12">
                <label for="short_description" class="form-label">Short Description</label>
                <textarea class="form-control" id="short_description" name="short_description" rows="4" data-cms-text><?= htmlspecialchars($viewModel->shortDescription) ?></textarea>
                <div class="form-text">This description feeds the public dance artist cards and the artist detail introduction.</div>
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
        </div>
    </div>
</section>

