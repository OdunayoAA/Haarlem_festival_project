<section id="landing-pages" class="container pb-5">
    <div class="cms-dashboard-section-head">
        <div>
            <p class="cms-dashboard-section-kicker">Fixed content</p>
            <h2>Landing pages</h2>
        </div>
    </div>

    <div class="cms-dashboard-grid" id="dashboard-landing-grid">
        <?php foreach ($viewModel->landingCards as $card): ?>
            <article class="cms-page-card<?= $card->useDetailStyle ? ' cms-page-card--detail' : '' ?>" data-event-type="<?= htmlspecialchars($card->eventTypeKey) ?>">
                <div class="cms-page-card__top"><span class="cms-page-card__kind"><?= htmlspecialchars($card->kind) ?></span><span class="cms-page-card__badge"><?= htmlspecialchars($card->badge) ?></span></div>
                <h3><?= htmlspecialchars($card->title) ?></h3>
                <p class="cms-page-card__slug"><?= htmlspecialchars($card->slug) ?></p>
                <p class="cms-page-card__meta"><?= htmlspecialchars($card->meta) ?></p>
                <div class="cms-page-card__actions">
                    <?php foreach ($card->actions as $action): ?>
                        <a href="<?= htmlspecialchars($action->url) ?>" class="<?= htmlspecialchars($action->cssClass) ?>"><?= htmlspecialchars($action->label) ?></a>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>