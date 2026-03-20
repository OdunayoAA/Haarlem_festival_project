<?php
$title = ($page->title ?? 'History of Haarlem') . ' – Haarlem Festival';
$css   = '/css/history/history.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main>
    <?php
    foreach ($page->sections as $section) {
        $data = $section->data;

        $historyView = __DIR__ . "/sections/{$section->sectionType}.php";
        $sharedView  = __DIR__ . "/../partials/sections/{$section->sectionType}.php";
        $view = is_file($historyView)
            ? $historyView
            : (is_file($sharedView) ? $sharedView : null);

        if ($view) {
            include $view;
        }
    }
    ?>
</main>

<!-- Modal -->
<?php
// Find modal config from tickets section
$ticketConfig = null;
foreach ($page->sections as $section) {
    if ($section->sectionType === 'tickets_section') {
        $ticketConfig = json_decode($section->content ?? '{}', true);
        break;
    }
}
$modalRegular = $ticketConfig['regular_ticket'] ?? [];
$modalFamily  = $ticketConfig['family_ticket']  ?? [];
?>
<div class="ticket-modal-overlay" id="ticketModal">
    <div class="ticket-modal">

        <!-- SECTION 1 — Header -->
        <div class="tm-header">
            <img
                class="tm-header-icon"
                src="/assets/history/yellow_ticket_icon.png"
                alt="Ticket icon" />
            <div class="tm-header-text">
                <h2 class="tm-header-title">Select Your Tickets</h2>
                <p class="tm-header-subtitle" id="tm-tour-label">—</p>
            </div>
            <button class="tm-close-btn" onclick="closeTicketModal()">✕</button>
        </div>

        <!-- SECTION 2 — Available spots bar -->
        <div class="tm-spots-bar">
            <span class="tm-spots-label">Available Spots</span>
            <div class="tm-spots-count">
                <span class="tm-spots-booked" id="tm-spots-booked">12</span>
                <span class="tm-spots-slash">\</span>
                <span class="tm-spots-max">12</span>
            </div>
        </div>

        <!-- SECTION 3 — Regular Ticket card -->
        <div class="tm-ticket-card" id="tm-card-regular">
            <div class="tm-ticket-card-top">
                <div class="tm-ticket-info">
                    <h3 class="tm-ticket-title">
                        <?= htmlspecialchars($modalRegular['label'] ?? 'Regular Ticket') ?>
                    </h3>
                    <p class="tm-ticket-subtitle">
                        <?= htmlspecialchars($modalRegular['subtitle'] ?? '1 Spot per ticket (12+ years)') ?>
                    </p>
                    <p class="tm-ticket-price" id="tm-price-regular">€17.50</p>
                </div>
                <div class="tm-ticket-counter">
                    <div class="tm-counter-controls">
                        <button class="tm-counter-btn tm-counter-btn--minus" onclick="updateCounter('regular', -1)">−</button>
                        <span class="tm-counter-value" id="tm-count-regular">0</span>
                        <button class="tm-counter-btn tm-counter-btn--plus" onclick="updateCounter('regular', 1)">+</button>
                    </div>
                </div>
            </div>
            <div class="tm-ticket-card-bottom">
                <p class="tm-ticket-subtotal" id="tm-subtotal-regular">Subtotal: €0.00</p>
                <button class="tm-ticket-remove" id="tm-remove-regular" onclick="removeTicket('regular')">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <polyline points="3 6 5 6 21 6" />
                        <path d="M19 6l-1 14H6L5 6" />
                        <path d="M10 11v6M14 11v6" />
                        <path d="M9 6V4h6v2" />
                    </svg>
                    <span>Remove</span>
                </button>
            </div>
        </div>

        <!-- SECTION 4 — Family Ticket card -->
        <div class="tm-ticket-card" id="tm-card-family">
            <div class="tm-ticket-card-top">
                <div class="tm-ticket-info">
                    <h3 class="tm-ticket-title">
                        <?= htmlspecialchars($modalFamily['label'] ?? 'Family Ticket') ?>
                    </h3>
                    <?php if (!empty($modalFamily['badge'])): ?>
                        <span class="tm-ticket-badge">
                            <?= htmlspecialchars($modalFamily['badge']) ?>
                        </span>
                    <?php endif; ?>
                    <p class="tm-ticket-subtitle">
                        <?= htmlspecialchars($modalFamily['subtitle'] ?? '4 Spots per ticket (Save €10!)') ?>
                    </p>
                    <p class="tm-ticket-price" id="tm-price-family">€60.00</p>
                </div>
                <div class="tm-ticket-counter">
                    <div class="tm-counter-controls">
                        <button class="tm-counter-btn tm-counter-btn--minus" onclick="updateCounter('family', -1)">−</button>
                        <span class="tm-counter-value" id="tm-count-family">0</span>
                        <button class="tm-counter-btn tm-counter-btn--plus" onclick="updateCounter('family', 1)">+</button>
                    </div>
                </div>
            </div>
            <div class="tm-ticket-card-bottom">
                <p class="tm-ticket-subtotal" id="tm-subtotal-family">Subtotal: €0.00</p>
                <button class="tm-ticket-remove" id="tm-remove-family" onclick="removeTicket('family')">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <polyline points="3 6 5 6 21 6" />
                        <path d="M19 6l-1 14H6L5 6" />
                        <path d="M10 11v6M14 11v6" />
                        <path d="M9 6V4h6v2" />
                    </svg>
                    <span>Remove</span>
                </button>
            </div>
        </div>

        <!-- SECTION 5 — Summary (hidden until Next clicked) -->
        <div class="tm-summary" id="tm-summary">
            <div class="tm-summary-row">
                <span class="tm-summary-label">Tickets Selected:</span>
                <span class="tm-summary-value" id="tm-summary-count">0</span>
            </div>
            <div class="tm-summary-row">
                <span class="tm-summary-total-label">Total:</span>
                <span class="tm-summary-total-value" id="tm-summary-total">€0.00</span>
            </div>
        </div>

        <!-- SECTION 6 — Action buttons -->
        <div class="tm-actions">
            <button class="tm-actions-btn tm-browse-btn" onclick="closeTicketModal()">
                Continue Browsing
            </button>
            <button
                class="tm-actions-btn tm-next-btn"
                id="tm-next-btn"
                disabled
                onclick="handleNextBtn()">
                Next
            </button>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<!-- =====================================================================
     LEAFLET
     ===================================================================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- =====================================================================
     MAP SCRIPT
     ===================================================================== -->
<?php
$locationData = [];
foreach ($page->sections as $section) {
    if ($section->sectionType === 'location_cards') {
        $locationData = $section->data['locations'] ?? [];
        break;
    }
}
?>
<script>
    const map = L.map('locations-map').setView([52.3813, 4.6368], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    const markerIcon = L.divIcon({
        className: '',
        html: `<svg width="28" height="36" viewBox="0 0 24 32" xmlns="http://www.w3.org/2000/svg">
             <path d="M12 0C7.589 0 4 3.589 4 8c0 7 8 16 8 16s8-9 8-16c0-4.411-3.589-8-8-8z"
                   fill="#FFBD7B" stroke="#24140C" stroke-width="1.2"/>
             <circle cx="12" cy="8" r="3" fill="#24140C"/>
           </svg>`,
        iconSize: [28, 36],
        iconAnchor: [14, 36],
        popupAnchor: [0, -36],
    });

    const locations = <?php echo json_encode(array_map(function ($loc) {
                            return [
                                'title'    => $loc['title'],
                                'subtitle' => $loc['subtitle'] ?? '',
                                'address'  => $loc['address']  ?? '',
                                'slug'     => $loc['slug'],
                                'lat'      => (float) ($loc['lat'] ?? 0),
                                'lng'      => (float) ($loc['lng'] ?? 0),
                            ];
                        }, $locationData)); ?>;

    locations.forEach(function(loc) {
        if (!loc.lat || !loc.lng) return;
        L.marker([loc.lat, loc.lng], {
                icon: markerIcon
            })
            .addTo(map)
            .bindPopup(
                `<strong style="font-family:serif;color:#24140C">${loc.title}</strong>
         <br><small style="color:#888">${loc.subtitle}</small>
         <br><small>${loc.address}</small>
         <br><a href="/history/${loc.slug}"
                style="color:#FFBD7B;font-weight:600;font-size:0.8rem;">
           View Venue →
         </a>`
            );
    });

    function panMapTo(lat, lng, title) {
        map.flyTo([lat, lng], 16, {
            duration: 1.2
        });
        map.eachLayer(function(layer) {
            if (layer instanceof L.Marker) {
                const pos = layer.getLatLng();
                if (Math.abs(pos.lat - lat) < 0.0001 && Math.abs(pos.lng - lng) < 0.0001) {
                    layer.openPopup();
                }
            }
        });
    }
</script>

<!-- =====================================================================
     MODAL SCRIPT
     ===================================================================== -->
<script>
    const ticketSelections = {
        regular: {
            ticketDay: '',
            ticketTime: '',
            ticketLanguage: ''
        },
        family: {
            ticketDay: '',
            ticketTime: '',
            ticketLanguage: ''
        },
    };

    function updateTicketSelection(ticketId) {
        const day = document.getElementById('day-' + ticketId).value;
        const time = document.getElementById('time-' + ticketId).value;
        const language = document.getElementById('language-' + ticketId).value;

        ticketSelections[ticketId].ticketDay = day;
        ticketSelections[ticketId].ticketTime = time;
        ticketSelections[ticketId].ticketLanguage = language;

        const btn = document.getElementById('btn-' + ticketId);
        btn.disabled = !(day && time && language);
    }

    function openTicketModal(ticketId) {
        resetModal();
        modalState.activeTicketId = ticketId;

        const {
            ticketDay,
            ticketTime,
            ticketLanguage
        } = ticketSelections[ticketId];

        document.getElementById('tm-tour-label').textContent =
            ticketDay + ' at ' + ticketTime + ' — ' + ticketLanguage + ' Tour';

        document.getElementById('ticketModal').classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    let modalState = {
        regularCount: 0,
        familyCount: 0,
        nextClicked: false,
        activeTicketId: null,
    };

    function closeTicketModal() {
        document.getElementById('ticketModal').classList.remove('is-open');
        document.body.style.overflow = '';
        setTimeout(resetModal, 260);
    }

    function resetModal() {
        modalState.regularCount = 0;
        modalState.familyCount = 0;
        modalState.nextClicked = false;

        document.getElementById('tm-count-regular').textContent = '0';
        document.getElementById('tm-count-family').textContent = '0';
        document.getElementById('tm-spots-booked').textContent = MODAL_MAX_SPOTS;

        ['regular', 'family'].forEach(function(type) {
            document.getElementById('tm-subtotal-' + type).classList.remove('is-visible');
            document.getElementById('tm-remove-' + type).classList.remove('is-visible');
            document.getElementById('tm-subtotal-' + type).textContent = 'Subtotal: €0.00';
        });

        document.getElementById('tm-summary').classList.remove('is-visible');

        const nextBtn = document.getElementById('tm-next-btn');
        nextBtn.disabled = true;
        nextBtn.innerHTML = 'Next';
    }

    function updateCounter(type, delta) {
        const spotsUsed = (modalState.regularCount * TICKET_CONFIG.regular.spots) +
            (modalState.familyCount * TICKET_CONFIG.family.spots);
        const spotsLeft = MODAL_MAX_SPOTS - spotsUsed;

        if (delta === 1) {
            if (TICKET_CONFIG[type].spots > spotsLeft) return;
        }

        if (delta === -1) {
            if (type === 'regular' && modalState.regularCount === 0) return;
            if (type === 'family' && modalState.familyCount === 0) return;
        }

        if (type === 'regular') modalState.regularCount += delta;
        if (type === 'family') modalState.familyCount += delta;

        document.getElementById('tm-count-regular').textContent = modalState.regularCount;
        document.getElementById('tm-count-family').textContent = modalState.familyCount;

        const newSpotsUsed = (modalState.regularCount * TICKET_CONFIG.regular.spots) +
            (modalState.familyCount * TICKET_CONFIG.family.spots);
        document.getElementById('tm-spots-booked').textContent = MODAL_MAX_SPOTS - newSpotsUsed;

        if (modalState.nextClicked) {
            refreshSubtotalsAndSummary();
        }

        refreshNextBtn();
    }

    function removeTicket(type) {
        if (type === 'regular') modalState.regularCount = 0;
        if (type === 'family') modalState.familyCount = 0;

        document.getElementById('tm-count-' + type).textContent = '0';

        document.getElementById('tm-subtotal-' + type).classList.remove('is-visible');
        document.getElementById('tm-remove-' + type).classList.remove('is-visible');

        const newSpotsUsed = (modalState.regularCount * TICKET_CONFIG.regular.spots) +
            (modalState.familyCount * TICKET_CONFIG.family.spots);
        document.getElementById('tm-spots-booked').textContent = MODAL_MAX_SPOTS - newSpotsUsed;

        refreshSubtotalsAndSummary();
        refreshNextBtn();
    }

    function handleNextBtn() {
        if (!modalState.nextClicked) {
            modalState.nextClicked = true;
            refreshSubtotalsAndSummary();

            const nextBtn = document.getElementById('tm-next-btn');
            nextBtn.innerHTML =
                `<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
           <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
           <line x1="3" y1="6" x2="21" y2="6"/>
           <path d="M16 10a4 4 0 01-8 0"/>
         </svg>
         View Tickets in My Program`;
        } else {
            const {
                ticketDay,
                ticketTime,
                ticketLanguage
            } = ticketSelections[modalState.activeTicketId];
            const regularTotal = modalState.regularCount * TICKET_CONFIG.regular.price;
            const familyTotal = modalState.familyCount * TICKET_CONFIG.family.price;
            const grandTotal = (regularTotal + familyTotal).toFixed(2);

            sessionStorage.setItem('grand_total', grandTotal);
            sessionStorage.setItem('ticket_day', ticketDay);
            sessionStorage.setItem('ticket_time', ticketTime);
            sessionStorage.setItem('ticket_lang', ticketLanguage);

            window.location.href = '/history/order-confirmation';
        }
    }

    function refreshSubtotalsAndSummary() {
        const regularTotal = modalState.regularCount * TICKET_CONFIG.regular.price;
        const familyTotal = modalState.familyCount * TICKET_CONFIG.family.price;
        const grandTotal = regularTotal + familyTotal;
        const totalTickets = modalState.regularCount + modalState.familyCount;

        if (modalState.regularCount > 0) {
            document.getElementById('tm-subtotal-regular').textContent =
                'Subtotal: €' + regularTotal.toFixed(2);
            document.getElementById('tm-subtotal-regular').classList.add('is-visible');
            document.getElementById('tm-remove-regular').classList.add('is-visible');
        } else {
            document.getElementById('tm-subtotal-regular').classList.remove('is-visible');
            document.getElementById('tm-remove-regular').classList.remove('is-visible');
        }

        if (modalState.familyCount > 0) {
            document.getElementById('tm-subtotal-family').textContent =
                'Subtotal: €' + familyTotal.toFixed(2);
            document.getElementById('tm-subtotal-family').classList.add('is-visible');
            document.getElementById('tm-remove-family').classList.add('is-visible');
        } else {
            document.getElementById('tm-subtotal-family').classList.remove('is-visible');
            document.getElementById('tm-remove-family').classList.remove('is-visible');
        }

        document.getElementById('tm-summary-count').textContent = totalTickets;
        document.getElementById('tm-summary-total').textContent = '€' + grandTotal.toFixed(2);

        if (totalTickets > 0) {
            document.getElementById('tm-summary').classList.add('is-visible');
        } else {
            document.getElementById('tm-summary').classList.remove('is-visible');
        }
    }

    function refreshNextBtn() {
        const totalTickets = modalState.regularCount + modalState.familyCount;
        document.getElementById('tm-next-btn').disabled = totalTickets < 1;
    }

    document.getElementById('ticketModal').addEventListener('click', function(e) {
        if (e.target === this) closeTicketModal();
    });
</script>