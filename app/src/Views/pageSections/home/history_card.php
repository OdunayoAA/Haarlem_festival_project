<?php
/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeSplitCardViewModel;

$vm = HomeSplitCardViewModel::fromSection($section);
?>
<section class="py-4">
    <article class="hf-home-split">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7">
                <?php if ($vm->imagePath !== ''): ?>
                    <div class="hf-home-split__media">
                        <img src="<?= htmlspecialchars($vm->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($vm->imageCaption !== ''): ?>
                            <div class="hf-home-split__caption"><?= htmlspecialchars($vm->imageCaption, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="hf-home-split__copy d-flex flex-column justify-content-between w-100">
                    <div>
                        <?php if ($vm->labelText !== ''): ?>
                            <p class="hf-section-label"><?= htmlspecialchars($vm->labelText, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if ($vm->title !== ''): ?>
                            <h3><?php
                                $titleText = htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8');
                                $titleText = str_replace("Haarlem&#039;s", '<span class="hf-accent-maroon">Haarlem&#039;s</span>', $titleText);
                                $titleText = str_replace('Rich Past', '<br>Rich <span class="hf-accent-maroon">Past</span>', $titleText);
                                echo $titleText;
                            ?></h3>
                        <?php endif; ?>

                        <?php if ($vm->bodyHtml !== ''): ?>
                            <div class="hf-home-split__body"><?= \App\Services\Admin\Cms\Text\CmsTextSanitizer::render($vm->bodyHtml) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if ($vm->btnText !== '' && $vm->btnUrl !== ''): ?>
                        <a class="hf-pillbtn hf-pillbtn--history mt-3" href="<?= htmlspecialchars($vm->btnUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($vm->btnText, ENT_QUOTES, 'UTF-8') ?>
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
