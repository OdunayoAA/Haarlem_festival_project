<?php
$data = json_decode($section->content ?? '{}', true) ?: [];

$heading   = htmlspecialchars($section->title ?? 'Tickets & Pricing');
$intro     = htmlspecialchars($data['intro'] ?? '');
$tickets   = $data['tickets'] ?? [];
$days      = $data['days'] ?? ['Thursday', 'Friday', 'Saturday', 'Sunday'];
$times     = $data['times'] ?? ['10:00', '13:00', '16:00'];
$languages = $data['languages'] ?? ['English', 'Dutch'];
$maxSpots  = (int) ($data['max_spots'] ?? 12);
$eventId   = (int) ($data['event_id'] ?? 0);
$basePath  = '/assets/history/';
?>

<section class="history-tickets" id="tickets">
    <h2 class="history-tickets__heading"><?= $heading ?></h2>
    <p class="history-tickets__intro"><?= nl2br($intro) ?></p>

    <div class="history-tickets__grid">
        <?php foreach ($tickets as $i => $ticket):
            $cardBg      = htmlspecialchars($ticket['card_bg'] ?? '#FFFFFF');
            $borderColor = htmlspecialchars($ticket['border_color'] ?? '#24140C');
            $btnColor    = htmlspecialchars($ticket['btn_color'] ?? '#24140C');
            $btnTextColor = ($btnColor === '#24140C') ? '#FFFFFF' : '#24140C';
            $ticketImage = !empty($ticket['image']) ? $basePath . htmlspecialchars($ticket['image']) : '';
        ?>
            <div class="history-ticket-card"
                 style="background: <?= $cardBg ?>; border: 2px solid <?= $borderColor ?>;"
                 data-ticket-index="<?= $i ?>"
                 data-price="<?= (float) ($ticket['price'] ?? 0) ?>">

                <?php if ($ticketImage): ?>
                    <img class="history-ticket-card__overlay-img"
                         src="<?= $ticketImage ?>"
                         alt=""
                         aria-hidden="true">
                <?php endif; ?>

                <div class="history-ticket-card__header">
                    <h3 class="history-ticket-card__title"><?= htmlspecialchars($ticket['title'] ?? '') ?></h3>
                    <p class="history-ticket-card__subtitle"><?= htmlspecialchars($ticket['subtitle'] ?? '') ?></p>
                </div>

                <div class="history-ticket-card__dropdowns">
                    <select class="history-ticket-card__select" data-field="day" aria-label="Select Day">
                        <option value="">Select Day</option>
                        <?php foreach ($days as $day): ?>
                            <option value="<?= htmlspecialchars($day) ?>"><?= htmlspecialchars($day) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select class="history-ticket-card__select" data-field="time" aria-label="Select Time">
                        <option value="">Select Time</option>
                        <?php foreach ($times as $time): ?>
                            <option value="<?= htmlspecialchars($time) ?>"><?= htmlspecialchars($time) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select class="history-ticket-card__select" data-field="language" aria-label="Select Language">
                        <option value="">Select Language</option>
                        <?php foreach ($languages as $lang): ?>
                            <option value="<?= htmlspecialchars($lang) ?>"><?= htmlspecialchars($lang) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="history-ticket-card__price"><?= htmlspecialchars($ticket['price_label'] ?? '') ?></div>

                <ul class="history-ticket-card__perks">
                    <?php foreach (($ticket['perks'] ?? []) as $perk): ?>
                        <li class="history-ticket-card__perk">
                            <span class="history-ticket-card__perk-icon">
                                <svg viewBox="0 0 24 24" fill="<?= $btnColor ?>" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                                </svg>
                            </span>
                            <?= htmlspecialchars($perk) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <button class="history-ticket-card__buy-btn"
                        style="background: <?= $btnColor ?>; color: <?= $btnTextColor ?>;"
                        type="button"
                        disabled
                        onclick="openHistoryModal(<?= $i ?>)">
                    <?= htmlspecialchars($ticket['btn_text'] ?? 'Buy Ticket') ?>
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</section>


<div class="history-modal-overlay" id="historyModalOverlay">
    <div class="history-modal" role="dialog" aria-modal="true" aria-label="Select your tickets">

        <!--Header -->
        <div class="history-modal__header">
            <div class="history-modal__icon">
                <img src="<?= $basePath ?>yellow_ticket_icon.png" alt="Ticket icon">
            </div>
            <div class="history-modal__header-text">
                <h3 class="history-modal__title">Select Your Tickets</h3>
                <p class="history-modal__subtitle" id="modalSubtitle">—</p>
            </div>
            <button class="history-modal__close" type="button" onclick="closeHistoryModal()" aria-label="Close">&times;</button>
        </div>

        <!-- Available Spots -->
        <div class="history-modal__spots">
            <span class="history-modal__spots-label">Available Spots</span>
            <span class="history-modal__spots-count">
                <span id="modalSpotsRemaining"><?= $maxSpots ?></span><sup>/<?= $maxSpots ?></sup>
            </span>
        </div>

        <!--Regular Ticket -->
        <div class="history-modal__ticket" data-modal-ticket="regular" data-unit-price="17.50" data-spots-per="1">
            <div class="history-modal__ticket-top">
                <div class="history-modal__ticket-info">
                    <h4 class="history-modal__ticket-title">Regular Ticket</h4>
                    <p class="history-modal__ticket-subtitle">1 Spot per ticket (12+ years)</p>
                </div>
                <div class="history-modal__ticket-controls">
                    <div class="history-modal__counter">
                        <button class="history-modal__counter-btn history-modal__counter-btn--minus" type="button" data-action="decrease">−</button>
                        <span class="history-modal__counter-value">0</span>
                        <button class="history-modal__counter-btn history-modal__counter-btn--plus" type="button" data-action="increase">+</button>
                    </div>
                    <button class="history-modal__ticket-remove" type="button">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        Remove
                    </button>
                </div>
            </div>
            <div class="history-modal__ticket-bottom">
                <span class="history-modal__ticket-price">€ 17.50</span>
                <span class="history-modal__ticket-subtotal">Subtotal: <strong>€ 0.00</strong></span>
            </div>
        </div>

        <!-- Family Ticket -->
        <div class="history-modal__ticket" data-modal-ticket="family" data-unit-price="60.00" data-spots-per="4">
            <div class="history-modal__ticket-top">
                <div class="history-modal__ticket-info">
                    <h4 class="history-modal__ticket-title">Family Ticket</h4>
                    <span class="history-modal__ticket-badge">Best Value</span>
                    <p class="history-modal__ticket-subtitle">4 Spots per ticket (Save €10!)</p>
                </div>
                <div class="history-modal__ticket-controls">
                    <div class="history-modal__counter">
                        <button class="history-modal__counter-btn history-modal__counter-btn--minus" type="button" data-action="decrease">−</button>
                        <span class="history-modal__counter-value">0</span>
                        <button class="history-modal__counter-btn history-modal__counter-btn--plus" type="button" data-action="increase">+</button>
                    </div>
                    <button class="history-modal__ticket-remove" type="button">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        Remove
                    </button>
                </div>
            </div>
            <div class="history-modal__ticket-bottom">
                <span class="history-modal__ticket-price">€ 60.00</span>
                <span class="history-modal__ticket-subtotal">Subtotal: <strong>€ 0.00</strong></span>
            </div>
        </div>

        <!-- Summary (hidden by default) -->
        <div class="history-modal__summary" id="modalSummary">
            <div class="history-modal__summary-row">
                <span>Tickets Selected:</span>
                <span id="modalTotalTickets">0</span>
            </div>
            <div class="history-modal__summary-row">
                <span>Total:</span>
                <span id="modalTotalPrice">€ 0.00</span>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="history-modal__actions">
            <button class="history-modal__btn history-modal__btn--browse" type="button" onclick="closeHistoryModal()">
                Continue Browsing
            </button>
            <button class="history-modal__btn history-modal__btn--next" type="button" id="modalNextBtn" disabled onclick="handleModalNext()">
                Next
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const MAX_SPOTS = <?= $maxSpots ?>;
    let modalState = { day: '', time: '', language: '', phase: 'select' };

    //Ticket card dropdown validation 
    document.querySelectorAll('.history-ticket-card').forEach(card => {
        const selects = card.querySelectorAll('.history-ticket-card__select');
        const buyBtn  = card.querySelector('.history-ticket-card__buy-btn');

        selects.forEach(sel => {
            sel.addEventListener('change', () => {
                const allSelected = [...selects].every(s => s.value !== '');
                buyBtn.disabled = !allSelected;
            });
        });
    });

    // Open modal 
    window.openHistoryModal = function(ticketIndex) {
        const card    = document.querySelectorAll('.history-ticket-card')[ticketIndex];
        const selects = card.querySelectorAll('.history-ticket-card__select');

        modalState.day      = selects[0]?.value || '';
        modalState.time     = selects[1]?.value || '';
        modalState.language = selects[2]?.value || '';
        modalState.phase    = 'select';

        document.getElementById('modalSubtitle').textContent =
            modalState.day + ' at ' + modalState.time + ' - ' + modalState.language + ' Tour';

        // Reset counters
        document.querySelectorAll('.history-modal__ticket').forEach(t => {
            t.querySelector('.history-modal__counter-value').textContent = '0';
            t.querySelector('.history-modal__ticket-subtotal').classList.remove('is-visible');
            t.querySelector('.history-modal__ticket-remove').classList.remove('is-visible');
        });
        document.getElementById('modalSummary').classList.remove('is-visible');
        document.getElementById('modalSpotsRemaining').textContent = MAX_SPOTS;

        const nextBtn = document.getElementById('modalNextBtn');
        nextBtn.innerHTML = 'Next';
        nextBtn.disabled = true;

        document.getElementById('historyModalOverlay').classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    // Close modal 
    window.closeHistoryModal = function() {
        document.getElementById('historyModalOverlay').classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.getElementById('historyModalOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeHistoryModal();
    });

    // Get total spots used 
    function getTotalSpotsUsed() {
        let spots = 0;
        document.querySelectorAll('.history-modal__ticket').forEach(t => {
            const count    = parseInt(t.querySelector('.history-modal__counter-value').textContent, 10) || 0;
            const spotsper = parseInt(t.dataset.spotsPer, 10) || 1;
            spots += count * spotsper;
        });
        return spots;
    }

    // Counter logic 
    document.querySelectorAll('.history-modal__counter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket   = this.closest('.history-modal__ticket');
            const counter  = ticket.querySelector('.history-modal__counter-value');
            const spotsper = parseInt(ticket.dataset.spotsPer, 10) || 1;
            let val = parseInt(counter.textContent, 10) || 0;

            if (this.dataset.action === 'increase') {
                const spotsUsed = getTotalSpotsUsed();
                const remaining = MAX_SPOTS - spotsUsed;
                if (remaining >= spotsper) {
                    val++;
                }
            } else {
                if (val > 0) val--;
            }

            counter.textContent = val;
            updateModalTotals();
        });
    });

    // Remove buttons 
    document.querySelectorAll('.history-modal__ticket-remove').forEach(btn => {
        btn.addEventListener('click', function() {
            const ticket  = this.closest('.history-modal__ticket');
            const counter = ticket.querySelector('.history-modal__counter-value');
            counter.textContent = '0';
            this.classList.remove('is-visible');
            ticket.querySelector('.history-modal__ticket-subtotal').classList.remove('is-visible');
            updateModalTotals();
        });
    });

    // Update totals 
    function updateModalTotals() {
        let totalTickets = 0;
        let totalPrice   = 0;
        let totalSpots   = 0;

        document.querySelectorAll('.history-modal__ticket').forEach(t => {
            const count    = parseInt(t.querySelector('.history-modal__counter-value').textContent, 10) || 0;
            const price    = parseFloat(t.dataset.unitPrice) || 0;
            const spotsper = parseInt(t.dataset.spotsPer, 10) || 1;

            totalTickets += count;
            totalPrice   += count * price;
            totalSpots   += count * spotsper;

            const subtotalEl = t.querySelector('.history-modal__ticket-subtotal strong');
            if (subtotalEl) subtotalEl.textContent = '€ ' + (count * price).toFixed(2);
        });

        const remaining = MAX_SPOTS - totalSpots;
        document.getElementById('modalSpotsRemaining').textContent = remaining;
        document.getElementById('modalTotalTickets').textContent = totalTickets;
        document.getElementById('modalTotalPrice').textContent = '€ ' + totalPrice.toFixed(2);

        document.getElementById('modalNextBtn').disabled = totalTickets === 0;
    }

    // Next button logic 
    window.handleModalNext = function() {
        if (modalState.phase === 'select') {
            document.querySelectorAll('.history-modal__ticket').forEach(t => {
                const count = parseInt(t.querySelector('.history-modal__counter-value').textContent, 10) || 0;
                if (count > 0) {
                    t.querySelector('.history-modal__ticket-subtotal').classList.add('is-visible');
                    t.querySelector('.history-modal__ticket-remove').classList.add('is-visible');
                }
            });
            document.getElementById('modalSummary').classList.add('is-visible');

            const nextBtn = document.getElementById('modalNextBtn');
            nextBtn.innerHTML = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg> View Tickets in My Program';
            modalState.phase = 'confirm';
        } else {
            window.location.href = '/program';
        }
    };
})();
</script>
