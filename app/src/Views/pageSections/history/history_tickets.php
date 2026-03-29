<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

$data = $section->data;
$heading = htmlspecialchars($section->title ?? 'Tickets & Pricing');
$payload = json_decode($section->content ?? '{}', true) ?: [];
$intro = htmlspecialchars((string) ($payload['intro'] ?? ''));
$maxSpots = (int) ($payload['max_spots'] ?? 0);
$dayHeader = htmlspecialchars((string) ($payload['dayHeader'] ?? 'Day'));
$dateHeader = htmlspecialchars((string) ($payload['dateHeader'] ?? 'Date'));
$timeHeader = htmlspecialchars((string) ($payload['timeHeader'] ?? 'Time'));
$languageHeader = htmlspecialchars((string) ($payload['languageHeader'] ?? 'Language'));
$seatsHeader = htmlspecialchars((string) ($payload['seatsHeader'] ?? 'Seats'));
$maxSpotsLabel = htmlspecialchars((string) ($payload['maxSpotsLabel'] ?? 'Maximum %d spots per session'));
$ticketCards = $data?->ticketCards ?? [];
$sessions = $data?->sessions ?? [];
?>

<section class="history-tickets" id="tickets">
    <h2 class="history-tickets__heading"><?= $heading ?></h2>
    <?php if ($intro !== ''): ?>
    <p class="history-tickets__intro"><?= nl2br($intro) ?></p>
    <?php endif; ?>

    <?php if ($ticketCards !== []): ?>
    <div class="history-tickets__grid">
        <?php foreach ($ticketCards as $ticket): ?>
        <article class="history-ticket-card">
            <div class="history-ticket-card__header">
                <h3 class="history-ticket-card__title"><?= htmlspecialchars((string) ($ticket->title ?? 'Ticket')) ?></h3>
                <p class="history-ticket-card__subtitle"><?= htmlspecialchars((string) ($ticket->note ?? '')) ?></p>
            </div>

            <div class="history-ticket-card__price"><?= htmlspecialchars((string) ($ticket->priceLabel ?? '')) ?></div>

            <ul class="history-ticket-card__perks">
                <li class="history-ticket-card__perk"><?= htmlspecialchars((string) ($ticket->spotLabel ?? '')) ?></li>
                <?php if ($maxSpots > 0): ?>
                <li class="history-ticket-card__perk"><?= htmlspecialchars(sprintf($maxSpotsLabel, $maxSpots)) ?></li>
                <?php endif; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($sessions !== []): ?>
    <div class="table-responsive mt-4">
        <table class="table table-bordered align-middle bg-white">
            <thead>
                <tr>
                    <th><?= $dayHeader ?></th>
                    <th><?= $dateHeader ?></th>
                    <th><?= $timeHeader ?></th>
                    <th><?= $languageHeader ?></th>
                    <th><?= $seatsHeader ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $session): ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($session->dayLabel ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($session->dateLabel ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($session->timeLabel ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) ($session->language ?? '')) ?></td>
                    <td><?= htmlspecialchars((string) (($session->availableSeats ?? 0) . ' / ' . ($session->totalSeats ?? 0))) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
