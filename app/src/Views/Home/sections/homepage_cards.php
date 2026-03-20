<?php

/** @var \App\ViewModels\Homepage\HomepageViewModel $viewModel */
?>
<section class="py-3 pb-5">
    <div class="row g-4">
        <?php foreach ($viewModel->cards as $card): ?>
        <div class="col-md-6 col-xl-4">
            <article class="hf-split h-100">
                <?php if ($card->imagePath !== ''): ?>
                <img src="<?= htmlspecialchars($card->imagePath, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($card->imageAlt, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>

                <div class="pad d-flex flex-column gap-3 h-100">
                    <?php if ($card->kicker !== ''): ?>
                    <p class="hf-section-label mb-0"><?= htmlspecialchars($card->kicker, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <h3 class="mb-0"><?= htmlspecialchars($card->title, ENT_QUOTES, 'UTF-8') ?></h3>

                    <?php if ($card->body !== ''): ?>
                    <p class="mb-0"><?= htmlspecialchars($card->body, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <?php if ($card->buttonHref !== ''): ?>
                    <div class="mt-auto">
                        <a class="btn btn-dark hf-pillbtn"
                            href="<?= htmlspecialchars($card->buttonHref, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($card->buttonLabel, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
</section>
