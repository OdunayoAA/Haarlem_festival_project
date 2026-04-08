<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryStrollViewModel;

$vm = HistoryStrollViewModel::fromSection($section);
?>

<section class="history-stroll" id="stroll">
    <h2 class="history-stroll__heading"><?= htmlspecialchars($vm->heading, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if ($vm->subtitle !== ''): ?>
        <p class="history-stroll__subtitle"><?= htmlspecialchars($vm->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</section>
