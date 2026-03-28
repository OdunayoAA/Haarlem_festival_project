<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\FestivalPass[] $passes */

$passes = $section->passes ?? [];
$titleText = $section->title ?? '/ All-Access pass';
$introText = $section->content ?? '';
$emptyText = $section->subtitle ?? 'Passes will appear here once they are added in the CMS.';
$eventId = (int) ($section->event?->id ?? $page->eventId ?? 0);
$defaultPassUrl = $eventId > 0 ? '/cart?event=' . urlencode((string) $eventId) : '/cart';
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
            $price = '€' . number_format($pass->price, 2);
            $badge = $pass->badgeText;
            $disclaimer = $pass->disclaimer;
            $imageUrl = trim((string) ($pass->imageUrl ?? ''));
            $buttonText = $pass->buttonText ?? 'BUY A PASS';
            $buttonUrl = $pass->buttonUrl ?? $defaultPassUrl;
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

                    <a href="<?= htmlspecialchars($buttonUrl) ?>" class="dance-pass-card__button">
                        <?= htmlspecialchars($buttonText) ?>
                    </a>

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
