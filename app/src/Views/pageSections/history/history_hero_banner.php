<?php
$data = json_decode($section->content ?? '{}', true) ?: [];
$basePath = '/assets/history/';

$heroTextTop    = htmlspecialchars($data['hero_text_top'] ?? 'THE');
$heroTextMiddle = htmlspecialchars($data['hero_text_middle'] ?? 'History');
$heroTextBottom = htmlspecialchars($data['hero_text_bottom'] ?? 'OF HAARLEM');

$bgImage     = $basePath . ($section->imageUrl ?? 'Hero_Section_History_Landing_Page.jpg');
$sphereImage = $basePath . ($data['sphere_image'] ?? 'Hero_Image_History_Landing_Pages.jpg');
$sphereCaption = htmlspecialchars($data['sphere_caption'] ?? '');

$btnText = htmlspecialchars($section->buttonText ?? 'Explore Historic Venues');
$btnUrl  = htmlspecialchars($section->buttonUrl ?? '#locations');
?>

<section class="history-hero">
    <div class="history-hero__bg" style="background-image: url('<?= $bgImage ?>');" aria-hidden="true"></div>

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
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>
        </div>

        <div class="history-hero__right">
            <div class="history-hero__sphere">
                <img src="<?= $sphereImage ?>" alt="<?= $sphereCaption ?>" loading="lazy">
                <?php if ($sphereCaption): ?>
                    <div class="history-hero__sphere-caption"><?= $sphereCaption ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
