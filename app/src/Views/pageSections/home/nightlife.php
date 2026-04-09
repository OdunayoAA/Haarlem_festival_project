<?php
/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeNightlifeViewModel;

$vm = HomeNightlifeViewModel::fromSections($page->sections);

if ($vm->isEmpty()) {
    return;
}
?>
<section class="hf-night py-4">
    <div class="hf-night-grid">
        <?php if ($vm->jazz !== null): ?>
        <article class="hf-night-card hf-night-card--jazz">
            <div class="hf-night-jazz-head">
                <?php if ($vm->jazz->labelText !== ''): ?>
                    <span class="hf-night-tag"><?= htmlspecialchars($vm->jazz->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                <?php if ($vm->jazz->title !== ''): ?>
                    <h4><?php
                        $t = htmlspecialchars($vm->jazz->title, ENT_QUOTES, 'UTF-8');
                        $t = str_replace(
                            'JAZZ Lead',
                            '<span class="accent">JAZZ</span><br><span class="accent">Lead</span>',
                            $t
                        );
                        echo $t;
                    ?></h4>
                <?php endif; ?>
            </div>

            <div class="hf-night-jazz-bottom">
                <?php if ($vm->jazz->imagePath !== ''): ?>
                    <img src="<?= htmlspecialchars($vm->jazz->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($vm->jazz->title, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="hf-night-jazz-overlay">
                    <?php if ($vm->jazz->content !== ''): ?>
                        <p><?= htmlspecialchars($vm->jazz->content, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <?php if ($vm->jazz->btnText !== '' && $vm->jazz->btnUrl !== ''): ?>
                        <a class="hf-pillbtn hf-pillbtn--history" href="<?= htmlspecialchars($vm->jazz->btnUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($vm->jazz->btnText, ENT_QUOTES, 'UTF-8') ?>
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

        <?php if ($vm->dance !== null): ?>
        <article class="hf-night-card hf-night-card--late">
            <div class="hf-night-late-top">
                <?php if ($vm->dance->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($vm->dance->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($vm->dance->title, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="hf-night-late-head">
                    <?php if ($vm->dance->labelText !== ''): ?>
                        <span class="hf-night-tag"><?= htmlspecialchars($vm->dance->labelText, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                    <?php if ($vm->dance->title !== ''): ?>
                        <h4><?php
                            $t = htmlspecialchars($vm->dance->title, ENT_QUOTES, 'UTF-8');
                            $t = str_replace(
                                'Late-Night Beats in Haarlem',
                                'Late&#8209;<span class="accent"><em>Night</em></span> Beats in<br><span class="accent">Haarlem</span>',
                                $t
                            );
                            echo $t;
                        ?></h4>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hf-night-late-copy">
                <?php if ($vm->dance->content !== ''): ?>
                <p><?= htmlspecialchars($vm->dance->content, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if ($vm->dance->btnText !== '' && $vm->dance->btnUrl !== ''): ?>
                <a class="hf-pillbtn hf-pillbtn--history" href="<?= htmlspecialchars($vm->dance->btnUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($vm->dance->btnText, ENT_QUOTES, 'UTF-8') ?>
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
