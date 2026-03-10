<?php
$event = $data['event'] ?? null;

$titleText = $section->title ?? 'About this performance';
$content   = $section->content ?? ($event['description'] ?? '');
?>
<!--
<section class="jazz-event-description">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>
            <p><?= nl2br(htmlspecialchars($content)) ?></p>
      </div>
</section>
-->

<section class="jazz-event-description">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>
            <p><?= nl2br(htmlspecialchars($content)) ?></p>
      </div>
</section>