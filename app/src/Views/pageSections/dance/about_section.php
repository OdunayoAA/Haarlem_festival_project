<?php /** @var \App\Models\Database\Content\PageSection $section */ ?>

<section class="dance-about">
    <div class="dance-about__inner">
        <div class="dance-about__media">
            <div class="dance-about__image-wrap">
                <img
                    src="<?= htmlspecialchars($section->imageUrl ?? '') ?>"
                    alt="<?= htmlspecialchars($section->title ?? '') ?>"
                    class="dance-about__image"
                >

                <div class="dance-about__image-frame"></div>

                <?php if (!empty($section->labelText) || !empty($section->subtitle)): ?>
                    <div class="dance-about__image-card">
                        <?php if (!empty($section->labelText)): ?>
                            <p class="dance-about__image-label">
                                <?= htmlspecialchars($section->labelText) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($section->subtitle)): ?>
                            <h3 class="dance-about__image-title">
                                <?= htmlspecialchars($section->subtitle) ?>
                            </h3>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="dance-about__content">
            <?php if (!empty($section->buttonText)): ?>
                <span class="dance-about__label">
                    <?= htmlspecialchars($section->buttonText) ?>
                </span>
            <?php endif; ?>

            <?php
            $safeTitle = htmlspecialchars($section->title ?? '');
            $safeTitle = str_replace('DANCE', '<span>DANCE</span>', $safeTitle);
            ?>
            <h2 class="dance-about__title"><?= $safeTitle ?></h2>

            <div class="dance-about__text">
                <?php foreach (preg_split("/\n\s*\n/", trim((string)($section->content ?? ''))) as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?>
                        <p><?= nl2br(htmlspecialchars(trim($paragraph))) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>