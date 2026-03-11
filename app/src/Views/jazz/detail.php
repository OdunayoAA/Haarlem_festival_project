<?php
$vm = $ViewBag['vm'];
$event = $vm['event'];
$sections = $vm['sections'] ?? [];
$sessions = $vm['sessions'] ?? [];
$gallery = $vm['gallery'] ?? [];

function sectionsOfType(array $sections, string $type): array {
    return array_values(array_filter($sections, fn($s) => ($s['section_type'] ?? '') === $type));
}
?>

<h1><?= htmlspecialchars($event['title']) ?></h1>
<p><?= nl2br(htmlspecialchars($event['description'] ?? '')) ?></p>

<?php if (!empty($event['hero_image'])): ?>
<img style="max-width: 600px" src="/assets/media/<?= htmlspecialchars($event['hero_image']) ?>" alt="">
<?php endif; ?>

<hr>

<h2>Sessions</h2>

<?php foreach ($sessions as $s): ?>
<div class="session-row">
      <div>
            <strong><?= htmlspecialchars($s['session_date']) ?></strong>
            <?= htmlspecialchars(substr($s['start_time'], 0, 5)) ?>–<?= htmlspecialchars(substr($s['end_time'], 0, 5)) ?>
            • <?= htmlspecialchars($s['location_name'] ?? '') ?>
            <?php if (!empty($s['hall_name'])): ?> (<?= htmlspecialchars($s['hall_name']) ?>)<?php endif; ?>
      </div>

      <div>
            <?php if ($s['min_price'] !== null): ?>
            From €<?= number_format((float)$s['min_price'], 2) ?>
            <?php else: ?>
            Free / No tickets
            <?php endif; ?>
      </div>

      <button type="button" class="js-open-ticket-modal" data-session-id="<?= (int)$s['id'] ?>">
            Tickets
      </button>
</div>
<?php endforeach; ?>

<hr>

<?php foreach ($sections as $sec): ?>
<section class="cms-block">
      <?php if (!empty($sec['title'])): ?>
      <h2><?= htmlspecialchars($sec['title']) ?></h2>
      <?php endif; ?>

      <?php if (($sec['section_type'] ?? '') === 'video_embed' && !empty($sec['content'])): ?>
      <div>
            <a href="<?= htmlspecialchars($sec['content']) ?>" target="_blank" rel="noopener">Open video</a>
      </div>
      <?php else: ?>
      <p><?= nl2br(htmlspecialchars($sec['content'] ?? '')) ?></p>
      <?php endif; ?>
</section>
<?php endforeach; ?>

<?php if ($gallery): ?>
<h2>Gallery</h2>
<div class="gallery">
      <?php foreach ($gallery as $img): ?>
      <img style="max-width:180px" src="/assets/media/<?= htmlspecialchars($img['file_name']) ?>" alt="">
      <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Modal container -->
<div id="ticket-modal-root"></div>

<script src="/assets/js/jazz.js"></script>