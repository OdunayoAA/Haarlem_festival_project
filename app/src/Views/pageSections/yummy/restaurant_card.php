<?php
/**
 * Restaurant card partial.
 * Expects $r as an associative array with keys:
 *   id, title, slug, description, card_image (Image|null), hero_image (Image|null),
 *   sessions (array), min_price (float|null)
 */
$cardImg = $r['card_image'] ?? null;
$imgSrc  = $cardImg ? '/assets/yummy/' . htmlspecialchars($cardImg->fileName) : '/assets/yummy/placeholder.png';
$imgAlt  = htmlspecialchars($r['title'] ?? '');
$descriptionText = \App\Services\Cms\Text\CmsTextSanitizer::toPlainText((string) ($r['description'] ?? ''));
?>
<div class="col-md-6">
    <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

        <div class="position-relative">
            <div class="ratio ratio-4x3">
                <img class="img-fluid object-fit-cover"
                     src="<?= $imgSrc ?>"
                     alt="<?= $imgAlt ?>">
            </div>

            <?php if (!empty($r['min_price'])): ?>
                <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark fw-bold">
                    From €<?= number_format((float)$r['min_price'], 2) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="card-body d-flex flex-column">
            <h5 class="fw-semibold mb-1"><?= htmlspecialchars($r['title'] ?? '') ?></h5>
            <p class="text-muted small mb-3"><?= htmlspecialchars($descriptionText) ?></p>

            <?php if (!empty($r['sessions'])): ?>
                <ul class="list-unstyled small text-muted mb-3">
                    <?php foreach ($r['sessions'] as $s): ?>
                        <?php
                            if (is_object($s)) {
                                $sessionDate = $s->sessionDate ?? '';
                                $startTime   = $s->startTime ?? '';
                                $endTime     = $s->endTime ?? '';
                                $availSeats  = $s->availableSeats ?? null;
                            } else {
                                $sessionDate = $s['session_date'] ?? '';
                                $startTime   = $s['start_time'] ?? '';
                                $endTime     = $s['end_time'] ?? '';
                                $availSeats  = $s['available_seats'] ?? null;
                            }
                        ?>
                        <li>
                            <?= htmlspecialchars($sessionDate) ?>
                            <?= date('H:i', strtotime($startTime)) ?>
                            –
                            <?= date('H:i', strtotime($endTime)) ?>
                            <?php if (isset($availSeats) && $availSeats <= 0): ?>
                                <span class="text-danger fw-semibold">(Sold out)</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <div class="mt-auto d-flex justify-content-end">
                <a class="btn btn-brand btn-sm"
                   href="/yummy/<?= htmlspecialchars($r['slug'] ?? '') ?>">
                    View details
                </a>
            </div>
        </div>

    </div>
</div>

