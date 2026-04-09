<?php
/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeAboutViewModel;

$vm             = HomeAboutViewModel::fromSection($section);
$primaryImage   = $vm->primaryImage;
$secondaryImage = $vm->secondaryImage;
$daysLabel      = $vm->daysLabel;
$eventsLabel    = $vm->eventsLabel;
$venuesLabel    = $vm->venuesLabel;
$bodyHtml       = $vm->bodyHtml;
?>
<section class="row g-5 align-items-center py-5 hf-home-intro-section">
    <div class="col-lg-6">
        <div class="hf-stats2">
            <article class="hf-card hf-card--stat hf-days">
                <span class="num"><?= htmlspecialchars($vm->dayCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($daysLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img1">
                <?php if ($primaryImage !== ''): ?>
                <img src="<?= htmlspecialchars($primaryImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-events">
                <span class="num"><?= htmlspecialchars($vm->eventTypeCount, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($eventsLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>

            <article class="hf-card hf-card--img hf-img2">
                <?php if ($secondaryImage !== ''): ?>
                <img src="<?= htmlspecialchars($secondaryImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
            </article>

            <article class="hf-card hf-card--stat hf-venues">
                <span class="num"><?= htmlspecialchars($vm->venueCountDisplay, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="label"><?= htmlspecialchars($venuesLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </article>
        </div>
    </div>

    <div class="col-lg-6">
        <article class="hf-about">
            <?php if ($vm->labelText !== ''): ?>
            <p class="hf-section-label"><?= htmlspecialchars($vm->labelText, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if ($vm->title !== ''): ?>
            <h2><?php
                $titleText  = htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8');
                $accentWord = htmlspecialchars($vm->accentWord, ENT_QUOTES, 'UTF-8');
                if ($accentWord !== '') {
                    $titleText = str_replace($accentWord, '<span class="accent">' . $accentWord . '</span>', $titleText);
                }
                echo nl2br($titleText);
            ?></h2>
            <?php endif; ?>

            <?php if ($bodyHtml !== ''): ?>
            <div><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($bodyHtml) ?></div>
            <?php endif; ?>
        </article>
    </div>
</section>
