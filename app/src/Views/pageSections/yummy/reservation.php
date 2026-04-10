<?php
/** @var \App\Models\Database\Content\PageSection $section */
$sessions = $section->sessions ?? [];
$event = $section->event ?? null;
$modalId = 'reservationModal-' . ($event->id ?? uniqid());
$isLoggedIn = isset($_SESSION['user']['id']) && (int) $_SESSION['user']['id'] > 0;
$modalTitle = $section->subtitle ?? 'Reservation Information';
$modalSubtitle = $section->labelText ?? 'Fill out the form below to reserve your table';
$buttonText = trim((string) ($section->buttonText ?? '')) !== '' ? (string) $section->buttonText : 'Reserve your Table';

$dates = [];
foreach ($sessions as $session) {
    if (!empty($session->sessionDate)) {
        $dates[] = $session->sessionDate;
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
                <?= htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8'); ?>
                <i class="bi bi-arrow-right"></i>
            </button>
            <?php else: ?>
            <a class="btn-cta" href="/login?redirect=<?= urlencode($_SERVER['REQUEST_URI'] ?? '/'); ?>">
                <?= htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8'); ?>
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
                    <h4 class="modal-title"><?= htmlspecialchars($modalTitle) ?></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <p class="modal-subtitle"><?= htmlspecialchars($modalSubtitle) ?></p>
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
                                <?php foreach ($sessions as $session): ?>
                                <?php
                                $timeLabel = '';
                                if (!empty($session->startTime) && !empty($session->endTime)) {
                                    $timeLabel = substr((string) $session->startTime, 0, 5) . ' - ' . substr((string) $session->endTime, 0, 5);
                                }
                                ?>
                                <option value="<?= htmlspecialchars($session->id ?? ''); ?>" data-session-date="<?= htmlspecialchars($session->sessionDate ?? ''); ?>">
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

    // Date â†’ time filter //
    const dateSelect = document.getElementById('reservation-date-' + modalId);
    const timeSelect = document.getElementById('reservation-time-' + modalId);

    if (dateSelect && timeSelect) {
        const allOptions = Array.from(timeSelect.options);
        dateSelect.addEventListener('change', () => {
            const value = dateSelect.value;
            timeSelect.value = '';
            timeSelect.querySelectorAll('option').forEach((option) => option.hidden = false);
            let firstVisible = null;

            if (value) {
                allOptions.forEach((option) => {
                    if (!option.value) return;
                    option.hidden = option.dataset.sessionDate !== value;
                    if (!option.hidden && !firstVisible) firstVisible = option;
                });
            }

            if (firstVisible) {
                firstVisible.selected = true;
                return;
            }
            timeSelect.value = '';
            timeSelect.options[0].selected = true;
        });
    }

    // Stepper buttons (adults / children) //
    const stepperMap = {
        ['adults-count-' + modalId]:   { input: 'adults-input-' + modalId,   min: 1 },
        ['children-count-' + modalId]: { input: 'children-input-' + modalId, min: 0 },
    };

    document.querySelectorAll('#' + modalId + ' .stepper-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const targetId = btn.dataset.target;
            const delta    = parseInt(btn.dataset.delta, 10);
            const config   = stepperMap[targetId];
            if (!config) return;

            const display = document.getElementById(targetId);
            const input   = document.getElementById(config.input);
            if (!display || !input) return;

            const current  = parseInt(display.textContent, 10) || 0;
            const newValue = Math.max(config.min, current + delta);

            display.textContent = newValue;
            input.value         = newValue;
        });
    });
})();
</script>
