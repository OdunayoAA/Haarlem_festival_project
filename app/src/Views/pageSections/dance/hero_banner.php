<?php /** @var \App\Models\PageSection $section */ ?>

<section class="dance-hero">
    <div
        class="dance-hero__background"
        style="background-image: url('<?= htmlspecialchars($section->imageUrl ?? '') ?>');">
    </div>

    <div class="dance-hero__overlay"></div>

    <div class="dance-hero__content">
        <?php if (!empty($section->labelText)): ?>
            <p class="dance-hero__small">
                <?= htmlspecialchars($section->labelText) ?>
            </p>
        <?php endif; ?>

        <h1 class="dance-hero__title">
            <?= htmlspecialchars($section->title ?? '') ?>
        </h1>

        <?php if (!empty($section->subtitle)): ?>
            <p class="dance-hero__subtitle">
                <?= htmlspecialchars($section->subtitle) ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($section->buttonText) && !empty($section->buttonUrl)): ?>
            <a href="<?= htmlspecialchars($section->buttonUrl) ?>" class="dance-hero__button">
                <?= htmlspecialchars($section->buttonText) ?>
            </a>
        <?php endif; ?>
    </div>
</section>