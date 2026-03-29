<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h4 mb-1">Sessions And Ticket Pricing</h2>
                <p class="text-muted mb-0">Manage the real sessions, seat limits, and ticket prices for this event.</p>
            </div>
            <button type="button" class="btn btn-outline-primary" data-add-session>Add Session</button>
        </div>

        <div class="d-flex flex-column gap-3" data-session-list data-next-index="<?= count($viewModel->sessions) ?>">
            <?php foreach ($viewModel->sessions as $sessionIndex => $session): ?>
            <?php
            $sessionFieldIndex = (string) $sessionIndex;
            $sessionDisplayIndex = $sessionIndex + 1;
            require __DIR__ . '/_session_item.php';
            ?>
            <?php endforeach; ?>
        </div>

        <template data-session-template>
            <?php
            $session = $viewModel->emptySession;
            $sessionFieldIndex = '__INDEX__';
            $sessionDisplayIndex = 1;
            require __DIR__ . '/_session_item.php';
            ?>
        </template>
    </div>
</section>
