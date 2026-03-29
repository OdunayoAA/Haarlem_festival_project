<?php
require_once __DIR__ . '/_helpers.php';

$jazzSection = homeFindFirstSection($page->sections, 'jazz_card');
$danceSection = homeFindFirstSection($page->sections, 'dance_card');

if ($jazzSection === null && $danceSection === null) {
    return;
}

$jazzImagePath = $jazzSection !== null ? homeSectionImagePath($jazzSection->imageUrl) : '';
$danceImagePath = $danceSection !== null ? homeSectionImagePath($danceSection->imageUrl) : '';
?>
<section class="hf-night py-4">
    <div class="hf-night-grid">
        <?php if ($jazzSection !== null): ?>
            <article class="hf-night-card hf-night-card--jazz">
                <div class="hf-night-jazz-head">
                    <?php if (($jazzSection->labelText ?? '') !== ''): ?>
                        <span class="hf-night-tag"><?= htmlspecialchars((string) $jazzSection->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>

                    <?php if (($jazzSection->title ?? '') !== ''): ?>
                        <h4><?php
                            $titleText = htmlspecialchars((string) $jazzSection->title, ENT_QUOTES, 'UTF-8');
                            $titleText = str_replace('JAZZ', '<span class="accent">JAZZ</span>', $titleText);
                            $titleText = str_replace('Lead', '<span class="accent">Lead</span>', $titleText);
                            echo $titleText;
                            ?></h4>
                    <?php endif; ?>
                </div>

                <div class="hf-night-jazz-media">
                    <?php if ($jazzImagePath !== ''): ?>
                        <img src="<?= htmlspecialchars($jazzImagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) ($jazzSection->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

                    <div class="hf-night-jazz-overlay">
                        <?php if (($jazzSection->content ?? '') !== ''): ?>
                            <p><?= htmlspecialchars((string) $jazzSection->content, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if (($jazzSection->buttonText ?? '') !== '' && ($jazzSection->buttonUrl ?? '') !== ''): ?>
                            <a class="hf-pillbtn hf-pillbtn--history" href="<?= htmlspecialchars((string) $jazzSection->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) $jazzSection->buttonText, ENT_QUOTES, 'UTF-8') ?>
                                <span class="hf-pillbtn__arrow">
                                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 12h14M12 5l7 7-7 7" stroke="#24140C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endif; ?>

        <?php if ($danceSection !== null): ?>
            <article class="hf-night-card hf-night-card--late">
                <div class="hf-night-late-media">
                    <?php if ($danceImagePath !== ''): ?>
                        <img src="<?= htmlspecialchars($danceImagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) ($danceSection->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

                    <div class="hf-night-late-media-overlay">
                        <?php if (($danceSection->labelText ?? '') !== ''): ?>
                            <span class="hf-night-tag"><?= htmlspecialchars((string) $danceSection->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>

                        <?php if (($danceSection->title ?? '') !== ''): ?>
                            <h4><?php
                                $danceTitle = htmlspecialchars((string) $danceSection->title, ENT_QUOTES, 'UTF-8');
                                $danceTitle = str_replace('Late-Night', 'Late-<span class="accent"><em>Night</em></span>', $danceTitle);
                                $danceTitle = str_replace('Haarlem', '<br><span class="accent">Haarlem</span>', $danceTitle);
                                echo $danceTitle;
                                ?></h4>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="hf-night-late-body">
                    <?php if (($danceSection->content ?? '') !== ''): ?>
                        <p><?= htmlspecialchars((string) $danceSection->content, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if (($danceSection->buttonText ?? '') !== '' && ($danceSection->buttonUrl ?? '') !== ''): ?>
                        <a class="hf-pillbtn hf-pillbtn--history" href="<?= htmlspecialchars((string) $danceSection->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars((string) $danceSection->buttonText, ENT_QUOTES, 'UTF-8') ?>
                            <span class="hf-pillbtn__arrow">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke="#24140C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>