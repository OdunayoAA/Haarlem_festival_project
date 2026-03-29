<?php

use App\ViewModels\Admin\Events\EventSessionViewModel;

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var EventSessionViewModel $session */
/** @var string|int $sessionFieldIndex */
/** @var int $sessionDisplayIndex */

$fieldIndex = (string) $sessionFieldIndex;
$fieldId = preg_replace('/[^a-zA-Z0-9_]+/', '_', $fieldIndex) ?? 'session';
?>

<div class="card" data-session-item>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="h5 mb-0" data-item-label="Session"><?= 'Session ' . $sessionDisplayIndex ?></h3>
            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-session>Remove</button>
        </div>

        <input type="hidden" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][id]" value="<?= htmlspecialchars($session->id) ?>">

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_location">Location</label>
                <select id="session_<?= htmlspecialchars($fieldId) ?>_location" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][location_id]" class="form-select <?= $session->locationError !== '' ? 'is-invalid' : '' ?>">
                    <?= $renderSelectOptions($viewModel->locationOptions, $session->locationId) ?>
                </select>
                <?php if ($session->locationError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->locationError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-6">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_hall">Hall</label>
                <select id="session_<?= htmlspecialchars($fieldId) ?>_hall" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][hall_id]" class="form-select <?= $session->hallError !== '' ? 'is-invalid' : '' ?>">
                    <?= $renderSelectOptions($viewModel->hallOptions, $session->hallId) ?>
                </select>
                <?php if ($session->hallError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->hallError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_date">Date</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_date" type="date" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][session_date]" value="<?= htmlspecialchars($session->sessionDate) ?>" class="form-control <?= $session->sessionDateError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($session->sessionDateError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->sessionDateError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_start">Start Time</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_start" type="time" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][start_time]" value="<?= htmlspecialchars($session->startTime) ?>" class="form-control <?= $session->startTimeError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($session->startTimeError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->startTimeError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_end">End Time</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_end" type="time" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][end_time]" value="<?= htmlspecialchars($session->endTime) ?>" class="form-control <?= $session->endTimeError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($session->endTimeError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->endTimeError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_language">Language</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_language" type="text" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][language]" value="<?= htmlspecialchars($session->language) ?>" class="form-control">
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_total_seats">Total Seats</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_total_seats" type="number" min="1" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][total_seats]" value="<?= htmlspecialchars($session->totalSeats) ?>" class="form-control <?= $session->totalSeatsError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($session->totalSeatsError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->totalSeatsError) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_available_seats">Available Seats</label>
                <input id="session_<?= htmlspecialchars($fieldId) ?>_available_seats" type="number" min="0" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][available_seats]" value="<?= htmlspecialchars($session->availableSeats) ?>" class="form-control <?= $session->availableSeatsError !== '' ? 'is-invalid' : '' ?>">
                <?php if ($session->availableSeatsError !== ''): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($session->availableSeatsError) ?></div>
                <?php endif; ?>
                <div class="form-text">Leave this empty to match the total seats on save.</div>
            </div>

            <div class="col-12">
                <label class="form-label" for="session_<?= htmlspecialchars($fieldId) ?>_remarks">Remarks</label>
                <textarea id="session_<?= htmlspecialchars($fieldId) ?>_remarks" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][remarks]" rows="3" class="form-control"><?= htmlspecialchars($session->remarks) ?></textarea>
            </div>

            <?php if ($viewModel->showDanceArtistPicker): ?>
            <div class="col-12">
                <label class="form-label d-block">Dance Artists</label>
                <div class="border rounded p-3 <?= $session->danceArtistsError !== '' ? 'border-danger' : '' ?>">
                    <div class="row g-2">
                        <?php foreach ($session->danceArtistOptions as $artistOption): ?>
                        <div class="col-12 col-md-6 col-xl-4">
                            <label class="form-check mb-0">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="sessions[<?= htmlspecialchars($fieldIndex) ?>][artist_ids][]"
                                    value="<?= htmlspecialchars($artistOption->value) ?>"
                                    <?= $artistOption->selected ? 'checked' : '' ?>
                                >
                                <span class="form-check-label"><?= htmlspecialchars($artistOption->label) ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if ($session->danceArtistsError !== ''): ?>
                <div class="text-danger small mt-2"><?= htmlspecialchars($session->danceArtistsError) ?></div>
                <?php else: ?>
                <div class="form-text">Select the artists that should appear on this dance session and feed the public dance program.</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="h6 mb-0">Ticket Prices</h4>
                <span class="small text-muted">Ticket types come from the database.</span>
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
                                <input type="hidden" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][ticket_prices][<?= (int) $priceIndex ?>][ticket_type_id]" value="<?= htmlspecialchars($ticketPrice->ticketTypeId) ?>">
                                <?= htmlspecialchars($ticketPrice->ticketTypeLabel) ?>
                            </td>
                            <td>
                                <input type="number" min="0" step="0.01" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][ticket_prices][<?= (int) $priceIndex ?>][price]" value="<?= htmlspecialchars($ticketPrice->price) ?>" class="form-control <?= $ticketPrice->priceError !== '' ? 'is-invalid' : '' ?>">
                                <?php if ($ticketPrice->priceError !== ''): ?>
                                <div class="invalid-feedback d-block"><?= htmlspecialchars($ticketPrice->priceError) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="number" min="0" step="0.01" name="sessions[<?= htmlspecialchars($fieldIndex) ?>][ticket_prices][<?= (int) $priceIndex ?>][discount]" value="<?= htmlspecialchars($ticketPrice->discount) ?>" class="form-control <?= $ticketPrice->discountError !== '' ? 'is-invalid' : '' ?>">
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
