<?php

/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

$imagePath = homeSectionImagePath($section->imageUrl);
$imageCaption = (string) ($section->subtitle ?? '');
?>
<section class="py-4">
    <article class="hf-home-split hf-home-split--reverse">
        <div class="row g-4 align-items-stretch flex-lg-row-reverse">
            <div class="col-lg-7">
                <?php if ($imagePath !== ''): ?>
                    <div class="hf-home-split__media">
                        <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($imageCaption !== ''): ?>
                            <div class="hf-home-split__caption"><?= htmlspecialchars($imageCaption, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="hf-home-split__copy d-flex flex-column justify-content-between w-100">
                    <div>
                        <?php if (($section->labelText ?? '') !== ''): ?>
                            <p class="hf-section-label"><?= htmlspecialchars((string) $section->labelText, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if (($section->title ?? '') !== ''): ?>
                            <h3><?php
                                $titleText = htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8');
                                $titleText = str_replace('Hear', '<span class="hf-accent-maroon">Hear</span>', $titleText);
                                $titleText = str_replace('Speak', '<br><span class="hf-accent-maroon">Speak</span>', $titleText);
                                echo $titleText;
                                ?></h3>
                        <?php endif; ?>

                        <?php if (($section->content ?? '') !== ''): ?>
                            <div class="hf-home-split__body"><?= \App\Services\Cms\Text\CmsTextSanitizer::render((string) $section->content) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if (($section->buttonText ?? '') !== '' && ($section->buttonUrl ?? '') !== ''): ?>
                        <a class="hf-pillbtn hf-pillbtn--history mt-3" href="<?= htmlspecialchars((string) $section->buttonUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars((string) $section->buttonText, ENT_QUOTES, 'UTF-8') ?>
                            <span class="hf-pillbtn__arrow">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke="#24140C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </article>
</section>