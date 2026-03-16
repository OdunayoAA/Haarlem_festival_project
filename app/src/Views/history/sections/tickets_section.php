<?php
/* ------------------------------------------------------------------
   PARTIAL: tickets_section.php
   Used by: History landing page
   $section->title     → "Tickets & Pricing"
   $section->subtitle  → subheading text
   $section->content   → JSON with ticket config, perks, badge
   $data['tickets']    → ticket types + prices from DB
   $data['sessions']   → tour days, times, languages from DB
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

// Decode JSON config
$config      = history_decode_content($section->content ?? '');
$subheading  = $config['subheading']     ?? '';
$regularCfg  = $config['regular_ticket'] ?? [];
$familyCfg   = $config['family_ticket']  ?? [];

// Ticket prices from DB
$tickets = $data['tickets']  ?? [];
$sessions = $data['sessions'] ?? [];

// Build prices map
$prices = [];
foreach ($tickets as $ticket) {
    $prices[strtolower($ticket['name'])] = (float) $ticket['price'];
}

// Build dropdown options
$days      = [];
$times     = [];
$languages = [];
foreach ($sessions as $session) {
    $dayName  = $session['day_name']   ?? '';
    $time     = $session['start_time'] ?? '';
    $language = $session['language']   ?? '';
    if ($dayName  && !in_array($dayName,  $days))      $days[]      = $dayName;
    if ($time     && !in_array($time,     $times))     $times[]     = $time;
    if ($language && !in_array($language, $languages)) $languages[] = $language;
}

// Available spots
$maxSpots = (int) ($sessions[0]['available_seats'] ?? $config['max_spots'] ?? 12);

// PHP array for JS TICKET_CONFIG
$regularPrice = $prices['regular'] ?? 17.50;
$familyPrice  = $prices['family']  ?? 60.00;
?>

<!-- =====================================================================
     SECTION: TICKETS & PRICING
     ===================================================================== -->
<section class="tickets-section" id="tickets">
  <div class="container">

    <!-- Header -->
    <h1 class="tickets-heading">
      <?= htmlspecialchars($section->title ?? 'Tickets & Pricing') ?>
    </h1>

    <!-- Subheading -->
    <p class="tickets-subheading">
      <?= htmlspecialchars($subheading) ?>
    </p>

    <!-- Cards -->
    <div class="tickets-cards-wrapper">

      <?php
        $ticketCards = [
          [
            'cfg'        => $regularCfg,
            'card_class' => 'ticket-card--regular',
            'btn_class'  => 'ticket-card-btn--dark',
            'has_image'  => true,
          ],
          [
            'cfg'        => $familyCfg,
            'card_class' => 'ticket-card--family',
            'btn_class'  => 'ticket-card-btn--warm',
            'has_image'  => false,
          ],
        ];
      ?>

      <?php foreach ($ticketCards as $card): ?>
        <?php $cfg = $card['cfg']; ?>

        <div class="ticket-card <?= htmlspecialchars($card['card_class']) ?>">

          <!-- SECTION 1 — Title + subtitle + optional image -->
          <div class="ticket-card-header">

            <h2 class="ticket-card-title">
              <?= htmlspecialchars($cfg['label'] ?? '') ?>
            </h2>

            <?php if (!empty($cfg['badge'])): ?>
              <span class="tm-ticket-badge">
                <?= htmlspecialchars($cfg['badge']) ?>
              </span>
            <?php endif; ?>

            <p class="ticket-card-subtitle">
              <?= htmlspecialchars($cfg['subtitle'] ?? '') ?>
            </p>

            <?php if ($card['has_image'] && !empty($cfg['image'])): ?>
              <img
                class="ticket-card-overlay-image"
                src="<?= $asset_base . htmlspecialchars($cfg['image']) ?>"
                alt="<?= htmlspecialchars($cfg['label'] ?? '') ?>"
              />
            <?php endif; ?>

          </div>

          <!-- SECTION 2 — Price -->
          <p class="ticket-card-price">
            €<?= number_format($prices[strtolower($cfg['id'] ?? '')] ?? 0, 2) ?>
          </p>

          <!-- SECTION 3 — Dropdowns -->
          <div class="ticket-card-selects">

            <!-- Select Day -->
            <select
              class="ticket-select"
              id="day-<?= htmlspecialchars($cfg['id'] ?? '') ?>"
              onchange="updateTicketSelection('<?= htmlspecialchars($cfg['id'] ?? '') ?>')"
            >
              <option value="">Select Day</option>
              <?php foreach ($days as $day): ?>
                <option value="<?= htmlspecialchars($day) ?>">
                  <?= htmlspecialchars($day) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <!-- Select Time -->
            <select
              class="ticket-select"
              id="time-<?= htmlspecialchars($cfg['id'] ?? '') ?>"
              onchange="updateTicketSelection('<?= htmlspecialchars($cfg['id'] ?? '') ?>')"
            >
              <option value="">Select Time</option>
              <?php foreach ($times as $time): ?>
                <option value="<?= htmlspecialchars($time) ?>">
                  <?= htmlspecialchars($time) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <!-- Select Language -->
            <select
              class="ticket-select"
              id="language-<?= htmlspecialchars($cfg['id'] ?? '') ?>"
              onchange="updateTicketSelection('<?= htmlspecialchars($cfg['id'] ?? '') ?>')"
            >
              <option value="">Select Language</option>
              <?php foreach ($languages as $language): ?>
                <option value="<?= htmlspecialchars($language) ?>">
                  <?= htmlspecialchars($language) ?>
                </option>
              <?php endforeach; ?>
            </select>

          </div>

          <!-- SECTION 4 — Perks checklist -->
          <ul class="ticket-card-perks">
            <?php foreach ($cfg['perks'] ?? [] as $perk): ?>
              <li class="ticket-card-perk">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span><?= htmlspecialchars($perk) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <!-- SECTION 5 — Book button -->
          <button
            id="btn-<?= htmlspecialchars($cfg['id'] ?? '') ?>"
            class="ticket-card-btn <?= htmlspecialchars($card['btn_class']) ?>"
            disabled
            onclick="openTicketModal('<?= htmlspecialchars($cfg['id'] ?? '') ?>')"
          >
            <?= htmlspecialchars($cfg['button_text'] ?? 'Buy Ticket') ?>
          </button>

        </div>

      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- Pass prices and spots to JS -->
<script>
  const MODAL_MAX_SPOTS = <?= $maxSpots ?>;
  const TICKET_CONFIG = {
    regular: {
      price: <?= $regularPrice ?>,
      spots: <?= (int) ($regularCfg['spots_per_ticket'] ?? 1) ?>
    },
    family: {
      price: <?= $familyPrice ?>,
      spots: <?= (int) ($familyCfg['spots_per_ticket'] ?? 4) ?>
    },
  };
</script>