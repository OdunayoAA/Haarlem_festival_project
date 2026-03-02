<?php
$vm = $ViewBag['vm'];
$sections = $vm['sections'] ?? [];
$cards = $vm['cards'] ?? [];

function sectionByType(array $sections, string $type): ?array {
    foreach ($sections as $s) if (($s['section_type'] ?? '') === $type) return $s;
    return null;
}

$hero = sectionByType($sections, 'hero');
$about = sectionByType($sections, 'about');
?>

<h1><?= htmlspecialchars($hero['title'] ?? 'HAARLEM JAZZ') ?></h1>
<p><?= nl2br(htmlspecialchars($hero['content'] ?? 'Discover the Jazz programme.')) ?></p>

<?php if ($about): ?>
<h2><?= htmlspecialchars($about['title'] ?? 'About') ?></h2>
<p><?= nl2br(htmlspecialchars($about['content'] ?? '')) ?></p>
<?php endif; ?>

<hr>

<div class="jazz-grid">
      <?php foreach ($cards as $c): ?>
      <article class="jazz-card">
            <?php if (!empty($c['card_image'])): ?>
            <img src="/assets/media/<?= htmlspecialchars($c['card_image']) ?>"
                  alt="<?= htmlspecialchars($c['title']) ?>">
            <?php endif; ?>

            <h3><?= htmlspecialchars($c['title']) ?></h3>

            <?php if (!empty($c['min_price'])): ?>
            <div>From €<?= number_format((float)$c['min_price'], 2) ?></div>
            <?php else: ?>
            <div>Free / No tickets</div>
            <?php endif; ?>

            <p><?= htmlspecialchars(mb_strimwidth($c['description'] ?? '', 0, 160, '...')) ?></p>

            <a href="/jazz/<?= htmlspecialchars($c['slug']) ?>">View details</a>
      </article>
      <?php endforeach; ?>
</div>

<script src="/assets/js/jazz.js"></script>