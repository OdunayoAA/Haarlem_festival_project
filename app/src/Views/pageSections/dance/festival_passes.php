<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Commerce\FestivalPass[] $passes
 */

$passes = $section->passes ?? [];
$titleText = $section->title ?? '/ All-Access pass';
$introText = $section->content ?? '';
$emptyText = $section->subtitle ?? 'Passes will appear here once they are added in the CMS.';
$eventId = (int) ($section->event?->id ?? $page->eventId ?? 0);
$returnTo = $eventId > 0 ? '/cart?event=' . $eventId : '/cart';
?>

<section class="dance-pass">
    <div class="dance-pass__inner">
        <div class="dance-pass-section__intro">
            <h2 class="dance-pass-section__title"><?= htmlspecialchars($titleText) ?></h2>

            <?php if (!empty($introText)): ?>
            <div class="dance-pass-section__text">
                <?php foreach (preg_split("/\n\s*\n/", trim($introText)) as $paragraph): ?>
                <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="dance-pass-grid">
            <?php if (empty($passes)): ?>
            <p class="dance-pass-section__empty"><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <?php foreach ($passes as $pass): ?>
            <?php
            $title = $pass->title ?: 'All-Access pass';
            $subtitle = $pass->subtitle;
            $price = 'EUR ' . number_format((float) ($pass->price ?? 0), 2);
            $badge = $pass->badgeText;
            $disclaimer = $pass->disclaimer;
            $imageUrl = trim((string) ($pass->imageUrl ?? ''));
            $buttonText = $pass->buttonText ?? 'BUY A PASS';
            ?>

            <article class="dance-pass-card">
                <?php if ($imageUrl !== ''): ?>
                <img class="dance-pass-card__image" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($title) ?>">
                <?php endif; ?>
                <div class="dance-pass-card__overlay"></div>
                <div class="dance-pass-card__ticket"></div>

                <?php if (!empty($badge)): ?>
                <div class="dance-pass-card__badge"><?= htmlspecialchars($badge) ?></div>
                <?php endif; ?>

                <div class="dance-pass-card__content">
                    <h3 class="dance-pass-card__title">
                        <?= htmlspecialchars($title) ?>
                        <?php if (!empty($subtitle)): ?>
                        <br><?= htmlspecialchars($subtitle) ?>
                        <?php endif; ?>
                    </h3>

                    <div class="dance-pass-card__price"><?= htmlspecialchars($price) ?></div>

                    <form method="post" action="/cart/passes/add">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars(\App\Framework\Csrf::token()) ?>">
                        <input type="hidden" name="festival_pass_id" value="<?= (int) ($pass->id ?? 0) ?>">
                        <input type="hidden" name="event_id" value="<?= $eventId ?>">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
                        <button type="submit" class="dance-pass-card__button"><?= htmlspecialchars($buttonText) ?></button>
                    </form>

                    <?php if (!empty($disclaimer)): ?>
                    <div class="dance-pass-card__note">
                        <?= htmlspecialchars($disclaimer) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
