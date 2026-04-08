<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryTicketsViewModel;

$vm = HistoryTicketsViewModel::fromSection($section);
?>

<section class="history-tickets" id="tickets">
    <h2 class="history-tickets__heading"><?= htmlspecialchars($vm->heading, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if ($vm->intro !== ''): ?>
        <p class="history-tickets__intro"><?= nl2br(htmlspecialchars($vm->intro, ENT_QUOTES, 'UTF-8')) ?></p>
    <?php endif; ?>

    <div class="history-tickets__grid">
        <?php foreach ($vm->tickets as $cardIndex => $ticket): ?>
            <?php $ticketImage = $vm->ticketImageUrl($ticket); ?>
            <div class="history-ticket-card"
                 data-ticket-index="<?= (int) $cardIndex ?>"
                 data-price="<?= htmlspecialchars((string) $ticket->price, ENT_QUOTES, 'UTF-8') ?>"
                 data-ticket-type-id="<?= (int) $ticket->ticketTypeId ?>"
                 data-card-bg="<?= htmlspecialchars($ticket->cardBg, ENT_QUOTES, 'UTF-8') ?>"
                 data-border-color="<?= htmlspecialchars($ticket->borderColor, ENT_QUOTES, 'UTF-8') ?>"
                 data-btn-color="<?= htmlspecialchars($ticket->btnColor, ENT_QUOTES, 'UTF-8') ?>"
                 data-btn-text-color="<?= htmlspecialchars($ticket->btnTextColor, ENT_QUOTES, 'UTF-8') ?>">

                <?php if ($ticketImage !== ''): ?>
                    <img class="history-ticket-card__overlay-img"
                         src="<?= htmlspecialchars($ticketImage, ENT_QUOTES, 'UTF-8') ?>"
                         alt=""
                         aria-hidden="true">
                <?php endif; ?>

                <div class="history-ticket-card__header">
                    <h3 class="history-ticket-card__title"><?= htmlspecialchars($ticket->title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="history-ticket-card__subtitle"><?= htmlspecialchars($ticket->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="history-ticket-card__dropdowns">
                    <select class="history-ticket-card__select" data-field="day" aria-label="Select Day">
                        <option value="">Select Day</option>
                        <?php foreach ($vm->days as $day): ?>
                            <option value="<?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select class="history-ticket-card__select" data-field="time" aria-label="Select Time">
                        <option value="">Select Time</option>
                        <?php foreach ($vm->times as $time): ?>
                            <option value="<?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select class="history-ticket-card__select" data-field="language" aria-label="Select Language">
                        <option value="">Select Language</option>
                        <?php foreach ($vm->languages as $language): ?>
                            <option value="<?= htmlspecialchars($language, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($language, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="history-ticket-card__price"><?= htmlspecialchars($ticket->priceLabel, ENT_QUOTES, 'UTF-8') ?></div>

                <ul class="history-ticket-card__perks">
                    <?php foreach ($ticket->perks as $perk): ?>
                        <li class="history-ticket-card__perk">
                            <span class="history-ticket-card__perk-icon">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                                </svg>
                            </span>
                            <?= htmlspecialchars($perk, ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <button class="history-ticket-card__buy-btn"
                        type="button"
                        disabled
                        onclick="openHistoryModal(<?= (int) $cardIndex ?>)">
                    <?= htmlspecialchars($ticket->btnText, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div class="history-modal-overlay" id="historyModalOverlay">
    <div class="history-modal" role="dialog" aria-modal="true" aria-label="Select your tickets">

        <div class="history-modal__header">
            <div class="history-modal__icon">
                <img src="<?= htmlspecialchars($vm->basePath . 'yellow_ticket_icon.png', ENT_QUOTES, 'UTF-8') ?>" alt="Ticket icon">
            </div>
            <div class="history-modal__header-text">
                <h3 class="history-modal__title">Select Your Tickets</h3>
                <p class="history-modal__subtitle" id="modalSubtitle">&mdash;</p>
            </div>
            <button class="history-modal__close" type="button" onclick="closeHistoryModal()" aria-label="Close">&times;</button>
        </div>

        <div class="history-modal__spots">
            <span class="history-modal__spots-label">Available Spots</span>
            <span class="history-modal__spots-count">
                <span id="modalSpotsRemaining"><?= (int) $vm->maxSpots ?></span><sup>/<?= (int) $vm->maxSpots ?></sup>
            </span>
        </div>

        <div class="history-modal__ticket" data-modal-ticket="regular" data-unit-price="17.50" data-spots-per="1" data-ticket-type-id="1">
            <div class="history-modal__ticket-top">
                <div class="history-modal__ticket-info">
                    <h4 class="history-modal__ticket-title">Regular Ticket</h4>
                    <p class="history-modal__ticket-subtitle">1 Spot per ticket (12+ years)</p>
                </div>
                <div class="history-modal__ticket-controls">
                    <div class="history-modal__counter">
                        <button class="history-modal__counter-btn history-modal__counter-btn--minus" type="button" data-action="decrease">&minus;</button>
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
                <span class="history-modal__ticket-price">&euro; 17.50</span>
                <span class="history-modal__ticket-subtotal">Subtotal: <strong>&euro; 0.00</strong></span>
            </div>
        </div>

        <div class="history-modal__ticket" data-modal-ticket="family" data-unit-price="60.00" data-spots-per="4" data-ticket-type-id="4">
            <div class="history-modal__ticket-top">
                <div class="history-modal__ticket-info">
                    <h4 class="history-modal__ticket-title">Family Ticket</h4>
                    <span class="history-modal__ticket-badge">Best Value</span>
                    <p class="history-modal__ticket-subtitle">4 Spots per ticket (Save &euro;10!)</p>
                </div>
                <div class="history-modal__ticket-controls">
                    <div class="history-modal__counter">
                        <button class="history-modal__counter-btn history-modal__counter-btn--minus" type="button" data-action="decrease">&minus;</button>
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
                <span class="history-modal__ticket-price">&euro; 60.00</span>
                <span class="history-modal__ticket-subtotal">Subtotal: <strong>&euro; 0.00</strong></span>
            </div>
        </div>

        <div class="history-modal__summary" id="modalSummary">
            <div class="history-modal__summary-row">
                <span>Tickets Selected:</span>
                <span id="modalTotalTickets">0</span>
            </div>
            <div class="history-modal__summary-row">
                <span>Total:</span>
                <span id="modalTotalPrice">&euro; 0.00</span>
            </div>
        </div>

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
    const MAX_SPOTS = <?= (int) $vm->maxSpots ?>;
    const EVENT_ID  = <?= (int) $vm->eventId ?>;
    const CSRF_TOKEN = '<?= htmlspecialchars($vm->csrfToken, ENT_QUOTES, 'UTF-8') ?>';
    const PRICE_LOOKUP = <?= json_encode($vm->ticketPriceLookup, JSON_UNESCAPED_UNICODE) ?>;
    const DAY_DATE_MAP = <?= json_encode($vm->dayDateMap, JSON_UNESCAPED_UNICODE) ?>;

    const modalState = { day: '', time: '', language: '', phase: 'select' };

    document.querySelectorAll('.history-ticket-card').forEach(function(card) {
        const selects = card.querySelectorAll('.history-ticket-card__select');
        const buyBtn  = card.querySelector('.history-ticket-card__buy-btn');

        card.style.background = card.dataset.cardBg;
        card.style.border = '2px solid ' + card.dataset.borderColor;
        buyBtn.style.background = card.dataset.btnColor;
        buyBtn.style.color = card.dataset.btnTextColor;

        card.querySelectorAll('.history-ticket-card__perk-icon svg').forEach(function(svg) {
            svg.setAttribute('fill', card.dataset.btnColor);
        });

        selects.forEach(function(select) {
            select.addEventListener('change', function() {
                const allSelected = Array.from(selects).every(function(other) { return other.value !== ''; });
                buyBtn.disabled = !allSelected;
            });
        });
    });

    function getTicketPriceId(day, time, language, ticketTypeId) {
        const date = DAY_DATE_MAP[day] || '';
        const key  = date + '|' + time + '|' + language + '|' + ticketTypeId;
        return PRICE_LOOKUP[key] || null;
    }

    async function submitToCart(tickets) {
        for (let index = 0; index < tickets.length; index++) {
            const ticket = tickets[index];
            const isLast = index === tickets.length - 1;

            if (isLast) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/cart/tickets/add';
                form.style.display = 'none';

                const fields = {
                    csrf: CSRF_TOKEN,
                    ticket_price_id: ticket.ticketPriceId,
                    quantity: ticket.quantity,
                    event_id: EVENT_ID,
                };

                for (const [name, value] of Object.entries(fields)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = value;
                    form.appendChild(input);
                }

                document.body.appendChild(form);
                form.submit();
            } else {
                await fetch('/cart/tickets/add', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        csrf: CSRF_TOKEN,
                        ticket_price_id: ticket.ticketPriceId,
                        quantity: ticket.quantity,
                        event_id: EVENT_ID,
                    }).toString(),
                });
            }
        }
    }

    window.openHistoryModal = function(ticketIndex) {
        const card = document.querySelectorAll('.history-ticket-card')[ticketIndex];
        const selects = card.querySelectorAll('.history-ticket-card__select');

        modalState.day      = selects[0]?.value || '';
        modalState.time     = selects[1]?.value || '';
        modalState.language = selects[2]?.value || '';
        modalState.phase    = 'select';

        document.getElementById('modalSubtitle').textContent =
            modalState.day + ' at ' + modalState.time + ' - ' + modalState.language + ' Tour';

        document.querySelectorAll('.history-modal__ticket').forEach(function(ticketEl) {
            ticketEl.querySelector('.history-modal__counter-value').textContent = '0';
            ticketEl.querySelector('.history-modal__ticket-subtotal').classList.remove('is-visible');
            ticketEl.querySelector('.history-modal__ticket-remove').classList.remove('is-visible');
        });
        document.getElementById('modalSummary').classList.remove('is-visible');
        document.getElementById('modalSpotsRemaining').textContent = MAX_SPOTS;

        const nextBtn = document.getElementById('modalNextBtn');
        nextBtn.innerHTML = 'Next';
        nextBtn.disabled = true;

        document.getElementById('historyModalOverlay').classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    window.closeHistoryModal = function() {
        document.getElementById('historyModalOverlay').classList.remove('is-open');
        document.body.style.overflow = '';
    };

    document.getElementById('historyModalOverlay').addEventListener('click', function(event) {
        if (event.target === this) closeHistoryModal();
    });

    function getTotalSpotsUsed() {
        let spots = 0;
        document.querySelectorAll('.history-modal__ticket').forEach(function(ticketEl) {
            const count    = parseInt(ticketEl.querySelector('.history-modal__counter-value').textContent, 10) || 0;
            const spotsPer = parseInt(ticketEl.dataset.spotsPer, 10) || 1;
            spots += count * spotsPer;
        });
        return spots;
    }

    document.querySelectorAll('.history-modal__counter-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            const ticketEl = this.closest('.history-modal__ticket');
            const counter  = ticketEl.querySelector('.history-modal__counter-value');
            const spotsPer = parseInt(ticketEl.dataset.spotsPer, 10) || 1;
            let   value    = parseInt(counter.textContent, 10) || 0;

            if (this.dataset.action === 'increase') {
                const remaining = MAX_SPOTS - getTotalSpotsUsed();
                if (remaining >= spotsPer) {
                    value++;
                }
            } else if (value > 0) {
                value--;
            }

            counter.textContent = value;
            updateModalTotals();
        });
    });

    document.querySelectorAll('.history-modal__ticket-remove').forEach(function(button) {
        button.addEventListener('click', function() {
            const ticketEl = this.closest('.history-modal__ticket');
            const counter  = ticketEl.querySelector('.history-modal__counter-value');
            counter.textContent = '0';
            this.classList.remove('is-visible');
            ticketEl.querySelector('.history-modal__ticket-subtotal').classList.remove('is-visible');
            updateModalTotals();
        });
    });

    function updateModalTotals() {
        let totalTickets = 0;
        let totalPrice   = 0;
        let totalSpots   = 0;

        document.querySelectorAll('.history-modal__ticket').forEach(function(ticketEl) {
            const count    = parseInt(ticketEl.querySelector('.history-modal__counter-value').textContent, 10) || 0;
            const price    = parseFloat(ticketEl.dataset.unitPrice) || 0;
            const spotsPer = parseInt(ticketEl.dataset.spotsPer, 10) || 1;

            totalTickets += count;
            totalPrice   += count * price;
            totalSpots   += count * spotsPer;

            const subtotalEl = ticketEl.querySelector('.history-modal__ticket-subtotal strong');
            if (subtotalEl) subtotalEl.textContent = '\u20AC ' + (count * price).toFixed(2);
        });

        const remaining = MAX_SPOTS - totalSpots;
        document.getElementById('modalSpotsRemaining').textContent = remaining;
        document.getElementById('modalTotalTickets').textContent = totalTickets;
        document.getElementById('modalTotalPrice').textContent = '\u20AC ' + totalPrice.toFixed(2);

        document.getElementById('modalNextBtn').disabled = totalTickets === 0;
    }

    window.handleModalNext = function() {
        if (modalState.phase === 'select') {
            document.querySelectorAll('.history-modal__ticket').forEach(function(ticketEl) {
                const count = parseInt(ticketEl.querySelector('.history-modal__counter-value').textContent, 10) || 0;
                if (count > 0) {
                    ticketEl.querySelector('.history-modal__ticket-subtotal').classList.add('is-visible');
                    ticketEl.querySelector('.history-modal__ticket-remove').classList.add('is-visible');
                }
            });
            document.getElementById('modalSummary').classList.add('is-visible');

            const nextBtn = document.getElementById('modalNextBtn');
            nextBtn.innerHTML = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg> Add to Cart';
            modalState.phase = 'confirm';
            return;
        }

        const ticketsToSubmit = [];

        document.querySelectorAll('.history-modal__ticket').forEach(function(ticketEl) {
            const count = parseInt(ticketEl.querySelector('.history-modal__counter-value').textContent, 10) || 0;
            if (count <= 0) return;

            const ticketTypeId  = parseInt(ticketEl.dataset.ticketTypeId, 10);
            const ticketPriceId = getTicketPriceId(modalState.day, modalState.time, modalState.language, ticketTypeId);

            if (!ticketPriceId) {
                alert('Could not find ticket price for your selection. Please try different options.');
                return;
            }

            ticketsToSubmit.push({
                ticketPriceId: ticketPriceId,
                quantity: count,
            });
        });

        if (ticketsToSubmit.length > 0) {
            submitToCart(ticketsToSubmit);
        }
    };
})();
</script>
