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

<section class="jazz-section jazz-pass">
    <div class="container-about-passes">
        <div class="pass-header">
            <img class="pass-header__icon" src="/assets/jazz/microphone.png" alt="Microphone">

            <div class="pass-header__text">
                <h2><?= htmlspecialchars($titleText) ?></h2>
                <p><?= nl2br(htmlspecialchars($introText)) ?></p>
            </div>
        </div>
    </div>

    <div class="container-all-access-passes">
        <div class="pass-grid">
            <?php if (empty($passes)): ?>
            <p class="text-light"><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <?php foreach ($passes as $pass): ?>
            <?php
            $imageUrl = trim((string) ($pass->imageUrl ?? ''));
            $title = $pass->title ?: 'Pass';
            $subtitle = $pass->subtitle;
            $price = '€' . number_format($pass->price, 2);
            $badge = $pass->badgeText;
            $disclaimer = $pass->disclaimer;
            $buttonText = $pass->buttonText ?? 'BUY A PASS';
            $buttonUrl = $pass->buttonUrl ?? $defaultPassUrl;
            ?>
            <article class="pass-card">
                <?php if ($imageUrl !== ''): ?>
                <img class="pass-card__image" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($title) ?>">
                <?php endif; ?>
                <div class="pass-card__overlay"></div>
                <div class="pass-card__ticket"></div>

                <?php if (!empty($badge)): ?>
                <div class="pass-card__best"><?= htmlspecialchars($badge) ?></div>
                <?php endif; ?>

                <div class="pass-card__content">
                    <h3 class="pass-card__title">
                        <?= htmlspecialchars($title) ?>
                        <?php if (!empty($subtitle)): ?>
                        <br><?= htmlspecialchars($subtitle) ?>
                        <?php endif; ?>
                    </h3>

                    <div class="pass-card__price"><?= htmlspecialchars($price) ?></div>

                    <a class="pass-card__btn" href="<?= htmlspecialchars($buttonUrl) ?>">
                        <?= htmlspecialchars($buttonText) ?>
                    </a>

                    <?php if (!empty($disclaimer)): ?>
                    <div class="pass-card__capacity">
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
