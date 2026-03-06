<?php
$vm = $ViewBag['vm'];
$h = $vm['header'];
$tickets = $vm['tickets'];
?>

<div class="ticket-modal-backdrop js-close-ticket-modal"></div>

<div class="ticket-modal">
      <button class="ticket-modal__close js-close-ticket-modal" type="button">×</button>

      <h3><?= htmlspecialchars($h['event_title']) ?></h3>
      <div>
            <?= htmlspecialchars($h['session_date']) ?>
            <?= htmlspecialchars(substr($h['start_time'], 0, 5)) ?>–<?= htmlspecialchars(substr($h['end_time'], 0, 5)) ?>
      </div>
      <div>
            <?= htmlspecialchars($h['location_name']) ?>
            <?php if (!empty($h['hall_name'])): ?> (<?= htmlspecialchars($h['hall_name']) ?>)<?php endif; ?>
      </div>
      <div>Seats left: <?= (int)$h['available_seats'] ?></div>

      <hr>

      <?php if (!$tickets): ?>
      <p>No tickets configured for this session.</p>
      <?php else: ?>
      <?php foreach ($tickets as $t): ?>
      <div class="ticket-row">
            <div><?= htmlspecialchars($t['ticket_type']) ?></div>
            <div>€<?= number_format((float)$t['price'], 2) ?></div>
            <button type="button" disabled>Add to My Program (later)</button>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
</div>