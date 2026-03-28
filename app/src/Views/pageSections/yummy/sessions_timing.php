<?php
$payload = json_decode($section->content ?? '{}', true) ?: [];
$sessions = $section->sessions ?? [];
$image = $section->image ?? null;
$title = $section->title ?? 'Sessions';
$body = trim((string) ($payload['body'] ?? $section->content ?? ''));
$availabilityLabel = trim((string) ($payload['availabilityLabel'] ?? 'Available / Total'));
$emptyStateLabel = trim((string) ($payload['emptyStateLabel'] ?? 'No sessions scheduled yet.'));
$sessionPrefix = trim((string) ($payload['sessionPrefix'] ?? 'Session'));
?>

<section id="sessions" class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-start g-4">
            <?php if ($image): ?>
            <div class="col-lg-5">
                <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow-sm">
                    <img src="<?= htmlspecialchars((string) ($image->fileName ?? '')); ?>" alt="<?= htmlspecialchars($title); ?>" class="img-fluid object-fit-cover">
                </div>
            </div>
            <?php endif; ?>

            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fw-bold mb-0"><?= htmlspecialchars($title); ?></h2>
                    <span class="text-muted small"><?= htmlspecialchars($availabilityLabel) ?></span>
                </div>
                <?php if ($body !== ''): ?>
                <p class="text-muted mb-4"><?= htmlspecialchars($body); ?></p>
                <?php endif; ?>

                <?php if (empty($sessions)): ?>
                <p class="text-muted"><?= htmlspecialchars($emptyStateLabel) ?></p>
                <?php else: ?>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($sessions as $idx => $s): ?>
                    <?php
                        $start = $s instanceof \App\Models\Session ? $s->startTime : ($s['start_time'] ?? '');
                        $end = $s instanceof \App\Models\Session ? $s->endTime : ($s['end_time'] ?? '');
                        $label = $sessionPrefix . ' ' . ($idx + 1) . ' : ' . date('H:i', strtotime($start)) . ' - ' . date('H:i', strtotime($end));
                    ?>
                    <li class="py-2 border-bottom">
                        <span class="fw-semibold"><?= htmlspecialchars($label); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
