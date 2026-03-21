<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */

$renderSelectOptions = static function (array $options, string $selectedValue): string {
    $html = '';

    foreach ($options as $option) {
        $html .= '<option value="' . htmlspecialchars($option->value) . '"' . ($option->value === $selectedValue ? ' selected' : '') . '>'
            . htmlspecialchars($option->label)
            . '</option>';
    }

    return $html;
};
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
<input type="hidden" name="current_hero_image" value="<?= htmlspecialchars($viewModel->heroImage) ?>">
<input type="hidden" name="current_promo_video_url" value="<?= htmlspecialchars($viewModel->promoVideoUrl) ?>">
<input type="hidden" name="current_promo_video_thumbnail" value="<?= htmlspecialchars($viewModel->promoVideoThumbnail) ?>">

<div class="row g-3">
    <?php if ($viewModel->showEventTypeSelector): ?>
    <div class="col-12 col-lg-6">
        <label for="event_type_id" class="form-label">Event Type</label>
        <select class="form-select <?= $viewModel->eventTypeError !== '' ? 'is-invalid' : '' ?>"
            id="event_type_id" name="event_type_id" data-event-type-select>
            <?php foreach ($viewModel->eventTypeOptions as $option): ?>
            <option value="<?= htmlspecialchars($option->value) ?>" <?= $option->selected ? 'selected' : '' ?>>
                <?= htmlspecialchars($option->label) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if ($viewModel->eventTypeError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->eventTypeError) ?></div>
        <?php endif; ?>
        <div class="form-text">Choose the event type first so the CMS can reuse the correct shared detail-page structure.</div>
    </div>

    <?php foreach ($viewModel->eventTypeTemplates as $template): ?>
    <div class="col-12<?= $template->eventTypeId === $viewModel->eventTypeId ? '' : ' d-none' ?>" data-event-type-panel="<?= htmlspecialchars($template->eventTypeId) ?>">
        <div class="alert alert-secondary mb-0">
            <strong><?= htmlspecialchars($template->eventTypeLabel) ?> template:</strong>
            <?php if ($template->defaultSectionLabels === []): ?>
            This event type does not have a shared detail-page section pattern yet, so the event will be created first and sections can be added afterwards.
            <?php else: ?>
            This event type will reuse the shared detail-page sections: <?= htmlspecialchars(implode(', ', $template->defaultSectionLabels)) ?>.
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <input type="hidden" name="event_type_id" value="<?= htmlspecialchars($viewModel->eventTypeId) ?>">
    <div class="col-12 col-lg-6">
        <label class="form-label">Event Type</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->eventTypeLabel) ?>" readonly>
        <div class="form-text">This event already belongs to its current shared event type, so the template is locked while you edit it.</div>
    </div>
    <?php endif; ?>

    <div class="col-12 col-lg-6">
        <label for="title" class="form-label">Event Title</label>
        <input type="text" class="form-control <?= $viewModel->titleError !== '' ? 'is-invalid' : '' ?>"
            id="title" name="title" value="<?= htmlspecialchars($viewModel->title) ?>">
        <?php if ($viewModel->titleError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->titleError) ?></div>
        <?php endif; ?>
        <div class="form-text">The CMS derives the event slug from this title when a new event is created or renamed.</div>
    </div>

    <div class="col-12 col-lg-6">
        <label class="form-label">Derived Slug</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($viewModel->derivedSlug) ?>" readonly>
        <div class="form-text">Admins do not type the slug directly.</div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control <?= $viewModel->descriptionError !== '' ? 'is-invalid' : '' ?>" id="description" name="description" rows="6" data-cms-text><?= htmlspecialchars($viewModel->description) ?></textarea>
        <?php if ($viewModel->descriptionError !== ''): ?>
        <div class="invalid-feedback d-block"><?= htmlspecialchars($viewModel->descriptionError) ?></div>
        <?php endif; ?>
        <div class="form-text">This content feeds the shared event detail pipeline.</div>
    </div>

    <div class="col-12 col-lg-4">
        <label for="hero_image_upload" class="form-label">Hero Image</label>
        <?php if ($viewModel->heroImage !== ''): ?>
        <div class="mb-2 rounded border p-2 bg-light">
            <div class="small text-muted mb-2">Current hero image</div>
            <img src="<?= htmlspecialchars($viewModel->heroImage) ?>" alt="Current hero image" class="img-fluid rounded mb-2">
            <div class="small text-break"><?= htmlspecialchars($viewModel->heroImage) ?></div>
        </div>
        <?php endif; ?>
        <input type="file" class="form-control <?= $viewModel->heroImageError !== '' ? 'is-invalid' : '' ?>"
            id="hero_image_upload" name="hero_image_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
        <?php if ($viewModel->heroImageError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->heroImageError) ?></div>
        <?php endif; ?>
        <div class="form-text">Upload a new hero image to replace the current one.</div>
    </div>

    <div class="col-12 col-lg-4">
        <label for="promo_video_upload" class="form-label">Promo Video</label>
        <?php if ($viewModel->promoVideoUrl !== ''): ?>
        <div class="mb-2 rounded border p-2 bg-light">
            <div class="small text-muted mb-2">Current promo video</div>
            <?php if (preg_match('/\.(mp4|webm|ogv)$/i', $viewModel->promoVideoUrl)): ?>
            <video controls class="w-100 rounded">
                <source src="<?= htmlspecialchars($viewModel->promoVideoUrl) ?>">
            </video>
            <?php endif; ?>
            <div class="small text-break mt-2"><?= htmlspecialchars($viewModel->promoVideoUrl) ?></div>
        </div>
        <?php endif; ?>
        <input type="file" class="form-control <?= $viewModel->promoVideoUrlError !== '' ? 'is-invalid' : '' ?>"
            id="promo_video_upload" name="promo_video_upload" accept="video/mp4,video/webm,video/ogg">
        <?php if ($viewModel->promoVideoUrlError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->promoVideoUrlError) ?></div>
        <?php endif; ?>
        <div class="form-text">Upload a promo video file directly instead of typing a URL.</div>
    </div>

    <div class="col-12 col-lg-4">
        <label for="promo_video_thumbnail_upload" class="form-label">Promo Video Thumbnail</label>
        <?php if ($viewModel->promoVideoThumbnail !== ''): ?>
        <div class="mb-2 rounded border p-2 bg-light">
            <div class="small text-muted mb-2">Current promo thumbnail</div>
            <img src="<?= htmlspecialchars($viewModel->promoVideoThumbnail) ?>" alt="Current promo thumbnail" class="img-fluid rounded mb-2">
            <div class="small text-break"><?= htmlspecialchars($viewModel->promoVideoThumbnail) ?></div>
        </div>
        <?php endif; ?>
        <input type="file" class="form-control <?= $viewModel->promoVideoThumbnailError !== '' ? 'is-invalid' : '' ?>"
            id="promo_video_thumbnail_upload" name="promo_video_thumbnail_upload" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
        <?php if ($viewModel->promoVideoThumbnailError !== ''): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($viewModel->promoVideoThumbnailError) ?></div>
        <?php endif; ?>
        <div class="form-text">Upload the thumbnail image used by the shared promo video block.</div>
    </div>
</div>

<hr class="my-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 mb-1">Sessions And Ticket Pricing</h2>
        <p class="text-muted mb-0">Manage the real sessions, seat limits, and ticket prices for this event.</p>
    </div>
    <button type="button" class="btn btn-outline-primary" data-add-session>Add Session</button>
</div>

<div class="d-flex flex-column gap-3" data-session-list>
    <?php foreach ($viewModel->sessions as $sessionIndex => $session): ?>
    <div class="card" data-session-item>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 mb-0">Session <?= (int) $sessionIndex + 1 ?></h3>
                <button type="button" class="btn btn-sm btn-outline-danger" data-remove-session>Remove</button>
            </div>

            <input type="hidden" name="sessions[<?= (int) $sessionIndex ?>][id]" value="<?= htmlspecialchars($session->id) ?>">

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Location</label>
                    <select name="sessions[<?= (int) $sessionIndex ?>][location_id]" class="form-select <?= $session->locationError !== '' ? 'is-invalid' : '' ?>">
                        <?= $renderSelectOptions($viewModel->locationOptions, $session->locationId) ?>
                    </select>
                    <?php if ($session->locationError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->locationError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Hall</label>
                    <select name="sessions[<?= (int) $sessionIndex ?>][hall_id]" class="form-select <?= $session->hallError !== '' ? 'is-invalid' : '' ?>">
                        <?= $renderSelectOptions($viewModel->hallOptions, $session->hallId) ?>
                    </select>
                    <?php if ($session->hallError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->hallError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Date</label>
                    <input type="date" name="sessions[<?= (int) $sessionIndex ?>][session_date]" value="<?= htmlspecialchars($session->sessionDate) ?>" class="form-control <?= $session->sessionDateError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($session->sessionDateError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->sessionDateError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="sessions[<?= (int) $sessionIndex ?>][start_time]" value="<?= htmlspecialchars($session->startTime) ?>" class="form-control <?= $session->startTimeError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($session->startTimeError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->startTimeError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">End Time</label>
                    <input type="time" name="sessions[<?= (int) $sessionIndex ?>][end_time]" value="<?= htmlspecialchars($session->endTime) ?>" class="form-control <?= $session->endTimeError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($session->endTimeError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->endTimeError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Language</label>
                    <input type="text" name="sessions[<?= (int) $sessionIndex ?>][language]" value="<?= htmlspecialchars($session->language) ?>" class="form-control">
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Total Seats</label>
                    <input type="number" min="1" name="sessions[<?= (int) $sessionIndex ?>][total_seats]" value="<?= htmlspecialchars($session->totalSeats) ?>" class="form-control <?= $session->totalSeatsError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($session->totalSeatsError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->totalSeatsError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Available Seats</label>
                    <input type="number" min="0" name="sessions[<?= (int) $sessionIndex ?>][available_seats]" value="<?= htmlspecialchars($session->availableSeats) ?>" class="form-control <?= $session->availableSeatsError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($session->availableSeatsError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($session->availableSeatsError) ?></div>
                    <?php endif; ?>
                    <div class="form-text">Leave this empty to match the total seat limit on save.</div>
                </div>

                <div class="col-12">
                    <label class="form-label">Remarks</label>
                    <textarea name="sessions[<?= (int) $sessionIndex ?>][remarks]" rows="3" class="form-control"><?= htmlspecialchars($session->remarks) ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="h6 mb-0">Ticket Prices</h4>
                    <span class="small text-muted">All ticket types come from the database.</span>
                </div>
                <?php if ($session->ticketPricesError !== ''): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($session->ticketPricesError) ?></div>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ticket Type</th>
                                <th>Base Price</th>
                                <th>Discount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($session->ticketPrices as $priceIndex => $ticketPrice): ?>
                            <tr>
                                <td>
                                    <input type="hidden" name="sessions[<?= (int) $sessionIndex ?>][ticket_prices][<?= (int) $priceIndex ?>][ticket_type_id]" value="<?= htmlspecialchars($ticketPrice->ticketTypeId) ?>">
                                    <?= htmlspecialchars($ticketPrice->ticketTypeLabel) ?>
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="sessions[<?= (int) $sessionIndex ?>][ticket_prices][<?= (int) $priceIndex ?>][price]" value="<?= htmlspecialchars($ticketPrice->price) ?>" class="form-control <?= $ticketPrice->priceError !== '' ? 'is-invalid' : '' ?>">
                                    <?php if ($ticketPrice->priceError !== ''): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($ticketPrice->priceError) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="sessions[<?= (int) $sessionIndex ?>][ticket_prices][<?= (int) $priceIndex ?>][discount]" value="<?= htmlspecialchars($ticketPrice->discount) ?>" class="form-control <?= $ticketPrice->discountError !== '' ? 'is-invalid' : '' ?>">
                                    <?php if ($ticketPrice->discountError !== ''): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($ticketPrice->discountError) ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<hr class="my-4">

<div class="mb-3">
    <h2 class="h4 mb-1">Festival Passes</h2>
    <p class="text-muted mb-0"><?= htmlspecialchars($viewModel->sharedPassNotice) ?></p>
</div>

<?php if ($viewModel->showPassManager): ?>
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-outline-primary" data-add-pass>Add Pass</button>
</div>

<div class="d-flex flex-column gap-3" data-pass-list>
    <?php foreach ($viewModel->passes as $passIndex => $festivalPass): ?>
    <div class="card" data-pass-item>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 mb-0">Pass <?= (int) $passIndex + 1 ?></h3>
                <button type="button" class="btn btn-sm btn-outline-danger" data-remove-pass>Remove</button>
            </div>

            <input type="hidden" name="passes[<?= (int) $passIndex ?>][id]" value="<?= htmlspecialchars($festivalPass->id) ?>">

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][title]" value="<?= htmlspecialchars($festivalPass->title) ?>" class="form-control <?= $festivalPass->titleError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($festivalPass->titleError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->titleError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][subtitle]" value="<?= htmlspecialchars($festivalPass->subtitle) ?>" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="passes[<?= (int) $passIndex ?>][description]" rows="4" class="form-control" data-cms-text><?= htmlspecialchars($festivalPass->description) ?></textarea>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Price</label>
                    <input type="number" min="0" step="0.01" name="passes[<?= (int) $passIndex ?>][price]" value="<?= htmlspecialchars($festivalPass->price) ?>" class="form-control <?= $festivalPass->priceError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($festivalPass->priceError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->priceError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Badge Text</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][badge_text]" value="<?= htmlspecialchars($festivalPass->badgeText) ?>" class="form-control">
                </div>

                <div class="col-12 col-lg-4">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="passes[<?= (int) $passIndex ?>][sort_order]" value="<?= htmlspecialchars($festivalPass->sortOrder) ?>" class="form-control <?= $festivalPass->sortOrderError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($festivalPass->sortOrderError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->sortOrderError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Image Path Or Filename</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][image_url]" value="<?= htmlspecialchars($festivalPass->imageUrl) ?>" class="form-control">
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Disclaimer</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][disclaimer]" value="<?= htmlspecialchars($festivalPass->disclaimer) ?>" class="form-control">
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][button_text]" value="<?= htmlspecialchars($festivalPass->buttonText) ?>" class="form-control">
                </div>

                <div class="col-12 col-lg-6">
                    <label class="form-label">Button URL</label>
                    <input type="text" name="passes[<?= (int) $passIndex ?>][button_url]" value="<?= htmlspecialchars($festivalPass->buttonUrl) ?>" class="form-control <?= $festivalPass->buttonUrlError !== '' ? 'is-invalid' : '' ?>">
                    <?php if ($festivalPass->buttonUrlError !== ''): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($festivalPass->buttonUrlError) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="passes[<?= (int) $passIndex ?>][is_visible]" value="1" <?= $festivalPass->isVisible ? 'checked' : '' ?>>
                        <label class="form-check-label">Visible on the public page</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-secondary mb-0">Create the event first, then come back here to edit the shared festival passes for its event type.</div>
<?php endif; ?>

<?php if ($viewModel->showEventTypeSelector): ?>
<script>
(() => {
    const eventTypeSelect = document.querySelector('[data-event-type-select]');
    const panels = Array.from(document.querySelectorAll('[data-event-type-panel]'));

    if (!eventTypeSelect) {
        return;
    }

    const applyEventTypeState = () => {
        const selectedType = eventTypeSelect.value;

        panels.forEach((panel) => {
            panel.classList.toggle('d-none', panel.getAttribute('data-event-type-panel') !== selectedType);
        });
    };

    eventTypeSelect.addEventListener('change', applyEventTypeState);
    applyEventTypeState();
})();
</script>
<?php endif; ?>

<script>
(() => {
    const reindexCollection = (container, itemSelector, prefix) => {
        Array.from(container.querySelectorAll(itemSelector)).forEach((item, itemIndex) => {
            item.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(new RegExp(prefix + '\\\\[\\\\d+\\\\]', 'g'), prefix + '[' + itemIndex + ']');
            });
        });
    };

    const clearClonedState = (item) => {
        item.querySelectorAll('.is-invalid').forEach((field) => field.classList.remove('is-invalid'));
        item.querySelectorAll('.invalid-feedback, .alert-danger').forEach((element) => {
            if (element.closest('[data-session-item]') === item || element.closest('[data-pass-item]') === item) {
                element.remove();
            }
        });

        item.querySelectorAll('input, textarea, select').forEach((field) => {
            if (field.type === 'hidden' && field.name.endsWith('[ticket_type_id]')) {
                return;
            }

            if (field.type === 'checkbox') {
                field.checked = true;
                return;
            }

            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
                return;
            }

            field.value = '';
        });

        item.querySelectorAll('[data-cms-text-ready="1"]').forEach((textarea) => {
            const editor = textarea.closest('.cms-text-editor');
            if (editor) {
                editor.remove();
            }
            textarea.dataset.cmsTextReady = '0';
            textarea.classList.remove('cms-text-editor__source');
        });
    };

    const sessionList = document.querySelector('[data-session-list]');
    const addSessionButton = document.querySelector('[data-add-session]');

    if (sessionList && addSessionButton) {
        addSessionButton.addEventListener('click', () => {
            const source = sessionList.querySelector('[data-session-item]');
            if (!source) {
                return;
            }

            const clone = source.cloneNode(true);
            clearClonedState(clone);
            sessionList.appendChild(clone);
            reindexCollection(sessionList, '[data-session-item]', 'sessions');
        });

        sessionList.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove-session]');
            if (!button) {
                return;
            }

            const item = button.closest('[data-session-item]');
            const items = sessionList.querySelectorAll('[data-session-item]');
            if (!item) {
                return;
            }

            if (items.length === 1) {
                clearClonedState(item);
            } else {
                item.remove();
            }

            reindexCollection(sessionList, '[data-session-item]', 'sessions');
        });
    }

    const passList = document.querySelector('[data-pass-list]');
    const addPassButton = document.querySelector('[data-add-pass]');

    if (passList && addPassButton) {
        addPassButton.addEventListener('click', () => {
            const source = passList.querySelector('[data-pass-item]');
            if (!source) {
                return;
            }

            const clone = source.cloneNode(true);
            clearClonedState(clone);
            passList.appendChild(clone);
            reindexCollection(passList, '[data-pass-item]', 'passes');
            if (window.CmsTextEditor) {
                window.CmsTextEditor.init(clone);
            }
        });

        passList.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove-pass]');
            if (!button) {
                return;
            }

            const item = button.closest('[data-pass-item]');
            const items = passList.querySelectorAll('[data-pass-item]');
            if (!item) {
                return;
            }

            if (items.length === 1) {
                clearClonedState(item);
                if (window.CmsTextEditor) {
                    window.CmsTextEditor.init(item);
                }
            } else {
                item.remove();
            }

            reindexCollection(passList, '[data-pass-item]', 'passes');
        });
    }
})();
</script>
