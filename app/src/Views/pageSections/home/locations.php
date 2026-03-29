<?php
/** @var \App\Models\PageSection $section */
/** @var string[] $filters */
/** @var \App\Models\Page\HomeLocationCard[] $locations */

require_once __DIR__ . '/_helpers.php';

$payload = homeSectionPayload($section);
$filters = is_array($section->filters ?? null) ? $section->filters : [];
$locations = is_array($section->locations ?? null) ? $section->locations : [];
$allLabel = homeSectionText($payload, 'allLabel');
$filterHeading = homeSectionText($payload, 'filterHeading');
$filterHelp = homeSectionText($payload, 'filterHelp');
$mapImage = homeSectionImagePath(homeSectionText($payload, 'mapImage'));
$bodyHtml = homeSectionText($payload, 'body');
?>
<section class="py-4 pb-5" id="home-locations">
    <article class="hf-locations">
        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <div class="pad">
                    <?php if (($section->title ?? '') !== ''): ?>
                    <h2 class="hf-locations-title"><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php endif; ?>

                    <?php if ($bodyHtml !== ''): ?>
                    <div class="hf-locations-sub mt-3"><?= \App\Services\Cms\Text\CmsTextSanitizer::render($bodyHtml) ?></div>
                    <?php endif; ?>

                    <?php if ($filterHeading !== ''): ?>
                    <div class="hf-filter-head"><?= htmlspecialchars($filterHeading, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <?php if ($filterHelp !== ''): ?>
                    <div class="hf-filter-help"><?= htmlspecialchars($filterHelp, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <div class="hf-filter-grid mb-3" data-home-filters>
                        <?php if ($allLabel !== ''): ?>
                        <button type="button" class="hf-filter-btn is-active" data-filter="all">
                            <?= htmlspecialchars($allLabel, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <?php endif; ?>

                        <?php foreach ($filters as $filter): ?>
                        <?php $filterSlug = homeLocationTagSlug((string) $filter); ?>
                        <button type="button" class="hf-filter-btn" data-filter="<?= htmlspecialchars($filterSlug, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars((string) $filter, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="pad">
                    <?php if ($mapImage !== ''): ?>
                    <div class="hf-map-card mb-3 overflow-hidden">
                        <img class="hf-map" src="<?= htmlspecialchars($mapImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) ($section->title ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <?php endif; ?>

                    <div class="row g-3" data-home-location-grid>
                        <?php foreach ($locations as $location): ?>
                        <?php
                            $tags = $location->tags;
                            $tagValue = implode(' ', array_map(static fn(string $tag): string => homeLocationTagSlug($tag), $tags));
                        ?>
                        <div class="col-md-6" data-location-tags="<?= htmlspecialchars($tagValue, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="hf-map-card p-3 h-100">
                                <strong><?= htmlspecialchars($location->name, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($location->address !== ''): ?>
                                <div class="hf-locations-copy mt-2"><?= htmlspecialchars($location->address, ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>
                                <?php if ($tags !== []): ?>
                                <div class="hf-location-tags mt-3">
                                    <?php foreach ($tags as $tag): ?>
                                    <span class="hf-location-tag"><?= htmlspecialchars((string) $tag, ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </article>
</section>

<script>
(function () {
    const root = document.currentScript?.previousElementSibling;
    const buttons = root?.querySelectorAll('[data-home-filters] .hf-filter-btn') || [];
    const cards = root?.querySelectorAll('[data-home-location-grid] [data-location-tags]') || [];

    if (buttons.length === 0 || cards.length === 0) {
        return;
    }

    const applyFilter = (filter) => {
        buttons.forEach((button) => {
            button.classList.toggle('is-active', button.dataset.filter === filter);
        });

        cards.forEach((card) => {
            const tags = (card.dataset.locationTags || '').split(/\s+/).filter(Boolean);
            const shouldShow = filter === 'all' || tags.includes(filter);
            card.classList.toggle('d-none', !shouldShow);
        });
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => applyFilter(button.dataset.filter || 'all'));
    });
})();
</script>
