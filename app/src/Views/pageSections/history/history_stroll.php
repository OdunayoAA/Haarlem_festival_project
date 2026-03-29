<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$heading  = htmlspecialchars($section->title ?? 'A Stroll through History');
$subtitle = htmlspecialchars($data['subtitle'] ?? '');
?>

<section class="history-stroll" id="stroll">
    <h2 class="history-stroll__heading"><?= $heading ?></h2>
    <?php if ($subtitle): ?>
        <p class="history-stroll__subtitle"><?= $subtitle ?></p>
    <?php endif; ?>
</section>
