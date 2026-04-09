<?php
/** @var \App\Models\Database\Content\PageSection $section */

$platforms = array_values(array_filter(array_map(
    static fn(string $line): string => trim($line),
    preg_split('/[\r\n,]+/', (string) ($section->content ?? '')) ?: []
)));
?>

<section class="dance-artist-platforms">
    <div class="dance-artist-platforms__row">
        <?php foreach ($platforms as $platform): ?>
        <span><?= htmlspecialchars($platform) ?></span>
        <?php endforeach; ?>
    </div>
</section>
