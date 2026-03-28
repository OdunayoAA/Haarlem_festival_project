<?php
/** @var \App\Models\PageSection $section */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sessions = $section->sessions ?? [];
$event = $section->event ?? null;
$modalId = 'reservationModal-' . ($event->id ?? uniqid());
$isLoggedIn = !empty($_SESSION['user']['id'] ?? null);

// Build date/time options from sessions
$dates = [];
foreach ($sessions as $s) {
    if (!empty($s->sessionDate)) {
        $dates[] = $s->sessionDate;
    }
}
$dates = array_values(array_unique($dates));
?>

<section class="reservation-section py-5">
    <div class="container d-flex justify-content-center">
        <div class="cta-banner w-100">
            <h2 class="cta-title mb-2"><?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>
            <p class="cta-text mb-3"><?= htmlspecialchars((string) ($section->content ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
            <?php if ($isLoggedIn): ?>
                <button type="button" class="btn-cta" data-bs-toggle="modal" data-bs-target="#<?= htmlspecialchars($modalId); ?>">
                    <?= htmlspecialchars((string) ($section->buttonText ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                    <i class="bi bi-arrow-right"></i>
                </button>
            <?php else: ?>
                <a class="btn-cta" href="/login?redirect=<?= urlencode($_SERVER['REQUEST_URI'] ?? '/'); ?>">
                    <?= htmlspecialchars((string) ($section->buttonText ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                    <i class="bi bi-arrow-right"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($isLoggedIn): ?>
<div class="modal fade" id="<?= htmlspecialchars($modalId); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header flex-column align-items-start">
                <div class="d-flex justify-content-between w-100">
                    <h4 class="modal-title">
                        <?= htmlspecialchars((string) ($section->subtitle ?? 'Reservation Information'), ENT_QUOTES, 'UTF-8'); ?>
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <p class="modal-subtitle">
                    <?= htmlspecialchars((string) ($section->labelText ?? 'Fill out the form below to reserve your table'), ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>

            <div class="modal-body">
                <form id="reservationForm" method="post" action="/reservation">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(\App\Framework\Csrf::token(), ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="event_id" value="<?= htmlspecialchars($event->id ?? ''); ?>">

                    <h5 class="section-title">Reservation Date and Time</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-calendar3"></i> Date <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="session_date" id="reservation-date-<?= htmlspecialchars($modalId); ?>" required>
                                <option value="" disabled selected>Select date</option>
                                <?php foreach ($dates as $date): ?>
                                    <?php $dateObj = new DateTimeImmutable($date); ?>
                                    <option value="<?= htmlspecialchars($date); ?>"><?= htmlspecialchars($dateObj->format('D d M')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-clock"></i> Time <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="session_id" id="reservation-time-<?= htmlspecialchars($modalId); ?>" required>
                                <option value="" disabled>Select Time</option>
                                <?php foreach ($sessions as $s): ?>
                                    <?php
                                        $timeLabel = '';
                                        if (!empty($s->startTime) && !empty($s->endTime)) {
                                            $timeLabel = substr((string) $s->startTime, 0, 5) . ' - ' . substr((string) $s->endTime, 0, 5);
                                        }
                                    ?>
                                    <option
                                        value="<?= htmlspecialchars($s->id ?? ''); ?>"
                                        data-session-date="<?= htmlspecialchars($s->sessionDate ?? ''); ?>"
                                    >
                                        <?= htmlspecialchars($timeLabel); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <hr class="divider">

                    <h5 class="section-title">Guest Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-people"></i> Number of Adults
                            </label>
                            <div class="guest-stepper">
                                <button type="button" class="stepper-btn" data-target="adults-count-<?= htmlspecialchars($modalId); ?>" data-delta="-1">-</button>
                                <span class="stepper-value" id="adults-count-<?= htmlspecialchars($modalId); ?>">1</span>
                                <button type="button" class="stepper-btn" data-target="adults-count-<?= htmlspecialchars($modalId); ?>" data-delta="1">+</button>
                            </div>
                            <input type="hidden" name="adults" value="1" id="adults-input-<?= htmlspecialchars($modalId); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="bi bi-people"></i> Number of Children
                            </label>
                            <div class="guest-stepper">
                                <button type="button" class="stepper-btn" data-target="children-count-<?= htmlspecialchars($modalId); ?>" data-delta="-1">-</button>
                                <span class="stepper-value" id="children-count-<?= htmlspecialchars($modalId); ?>">0</span>
                                <button type="button" class="stepper-btn" data-target="children-count-<?= htmlspecialchars($modalId); ?>" data-delta="1">+</button>
                            </div>
                            <input type="hidden" name="children" value="0" id="children-input-<?= htmlspecialchars($modalId); ?>">
                        </div>
                    </div>

                    <hr class="divider">

                    <h5 class="section-title">Additional Information</h5>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-cup-hot"></i> Dietary Restrictions <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" name="dietary" placeholder="Please list any dietary restrictions (e.g. vegan, nut allergy)" required>
                    </div>
                 
                    <div class="notice-box">
                        <strong>Please note:</strong> A &euro;10 fee per person applies and will be deducted from the final bill.
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-custom btn-cancel" data-bs-dismiss="modal">
                            Cancel
                            <div class="icon-circle"><i class="bi bi-arrow-right"></i></div>
                        </button>
                        <button type="submit" class="btn btn-custom btn-submit">
                            Make a Reservation
                            <div class="icon-circle"><i class="bi bi-arrow-right"></i></div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function() {
    const modalId = <?= json_encode($modalId); ?>;
    const dateSelect = document.getElementById('reservation-date-' + modalId);
    const timeSelect = document.getElementById('reservation-time-' + modalId);

    // Filter time options by selected date
    if (dateSelect && timeSelect) {
        const allOptions = Array.from(timeSelect.options);
        dateSelect.addEventListener('change', () => {
            const val = dateSelect.value;
            timeSelect.value = '';
            timeSelect.querySelectorAll('option').forEach(opt => opt.hidden = false);
            let firstVisible = null;
            if (val) {
                allOptions.forEach(opt => {
                    if (!opt.value) return;
                    opt.hidden = opt.dataset.sessionDate !== val;
                    if (!opt.hidden && !firstVisible) {
                        firstVisible = opt;
                    }
                });
            }
            if (firstVisible) {
                firstVisible.selected = true;
            } else {
                // no times for selected date; force user to pick another date
                timeSelect.value = '';
                timeSelect.options[0].selected = true;
            }
        });
    }

    // Stepper logic
    document.querySelectorAll('#' + modalId + ' .stepper-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.target;
            const delta = parseInt(btn.dataset.delta, 10);
            const displayEl = document.getElementById(targetId);
            if (!displayEl) return;
            const hiddenInput = document.getElementById(targetId.replace('count', 'input'));
            let current = parseInt(displayEl.textContent, 10) || 0;
            current = Math.max(0, current + delta);
            displayEl.textContent = current;
            if (hiddenInput) hiddenInput.value = current;
        });
    });

    // Ensure time options reflect initial date selection
    if (dateSelect && timeSelect && dateSelect.value) {
        dateSelect.dispatchEvent(new Event('change'));
    }
})();
</script>
