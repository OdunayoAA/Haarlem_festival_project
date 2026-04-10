<?php
// Generic event card router for home page. //
// Maps the seeded `event_card` sections (titles: Jazz, Yummy, Dance, Stories, History) //
// to their specific partials so they actually render. //

$titleKey = strtolower(trim($section->title ?? ''));

// Map title → partial file within this folder. //
$map = [
    'jazz'    => __DIR__ . '/jazz_card.php',
    'yummy'   => __DIR__ . '/yummy_card.php',
    'dance'   => __DIR__ . '/dance_card.php',
    'stories' => __DIR__ . '/stories_card.php',
    'history' => __DIR__ . '/history_card.php',
];

$partial = $map[$titleKey] ?? null;

if ($partial && is_file($partial)) {
    include $partial;
} else {
    // Fallback minimal card if we ever get an unknown title. //
    ?>
    <section class="py-4">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($section->title ?? 'Event') ?></h4>
                    <?php if (!empty($section->content)): ?>
                        <p class="text-muted mb-0"><?= htmlspecialchars($section->content) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
}
