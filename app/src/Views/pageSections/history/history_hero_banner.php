<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$resolveMediaPath = static function (?string $path, string $fallback = ''): string {
    $value = trim((string) $path);
    if ($value === '') {
        $value = trim($fallback);
    }
    if ($value === '') {
        return '';
    }
    if (preg_match('#^(?:/|https?://|//|data:)#i', $value) === 1) {
        return $value;
    }
    return '/assets/history/' . ltrim($value, '/');
};

$heroTextTop = htmlspecialchars($data['hero_text_top'] ?? 'THE');
$heroTextMiddle = htmlspecialchars($data['hero_text_middle'] ?? 'History');
$heroTextBottom = htmlspecialchars($data['hero_text_bottom'] ?? 'OF HAARLEM');
$bgImage = $resolveMediaPath($section->imageUrl, 'Hero_Section_History_Landing_Page.jpg');
$sphereImage = $resolveMediaPath($data['sphere_image'] ?? '', 'Hero_Image_History_Landing_Pages.jpg');
$sphereCaption = htmlspecialchars($data['sphere_caption'] ?? '');
$btnText = htmlspecialchars($section->buttonText ?? 'Explore Historic Venues');
$btnUrl = htmlspecialchars($section->buttonUrl ?? '#locations');
?>

<section class="history-hero">
    <?php if ($bgImage !== ''): ?>
    <img class="history-hero__bg-image" src="<?= htmlspecialchars($bgImage) ?>" alt="" aria-hidden="true">
    <?php endif; ?>

    <div class="history-hero__inner">
        <div class="history-hero__left">
            <div class="history-hero__title">
                <span class="history-hero__title-top"><?= $heroTextTop ?></span>
                <span class="history-hero__title-middle"><?= $heroTextMiddle ?></span>
                <span class="history-hero__title-bottom"><?= $heroTextBottom ?></span>
            </div>

            <a href="<?= $btnUrl ?>" class="history-btn">
                <?= $btnText ?>
                <span class="history-btn__arrow">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>

        <div class="history-hero__right">
            <div class="history-hero__sphere">
                <?php if ($sphereImage !== ''): ?>
                <img src="<?= htmlspecialchars($sphereImage) ?>" alt="<?= $sphereCaption ?>" loading="lazy">
                <?php endif; ?>
                <?php if ($sphereCaption !== ''): ?>
                <div class="history-hero__sphere-caption"><?= $sphereCaption ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
