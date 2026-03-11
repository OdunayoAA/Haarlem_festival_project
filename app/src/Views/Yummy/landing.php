<?php
// Views/Yummy/landing.php
$title = ($page->title ?? 'Yummy') . ' – Haarlem Festival';
$css   = '/css/yummy/homePage.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php
        $howItWorks = [];
        $renderedHow = false;

        // First pass: collect how_it_works
        foreach ($page->sections as $section) {
            if ($section->sectionType === 'how_it_works') {
                $howItWorks[] = $section;
            }
        }

        // Second pass: render in order, injecting steps right after about section
        foreach ($page->sections as $section) {
            if ($section->sectionType === 'how_it_works') continue; // deferred

            // Custom render for restaurant cards: include filters + cards + map
            if ($section->sectionType === 'restaurant_cards') {
                $restaurants = $section->data['restaurants'] ?? [];
                $filters     = $section->data['filters']     ?? null;
                ?>
                <section id="restaurants" class="py-5 bg-light">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-3 mb-4">
                                <?php include __DIR__ . '/sections/restaurant_filters.php'; ?>
                            </div>

                            <div class="col-lg-6 mb-4">
                                <div class="row g-4">
                                    <?php if (empty($restaurants ?? [])): ?>
                                        <p class="text-muted">No restaurants available yet.</p>
                                    <?php else: ?>
                                        <?php foreach ($restaurants as $r): ?>
                                            <?php include __DIR__ . '/sections/restaurant_card.php'; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <?php include __DIR__ . '/sections/restaurant_map.php'; ?>
                            </div>

                        </div>
                    </div>
                </section>
                <?php
                continue;
            }

            $yummyView  = __DIR__ . "/sections/{$section->sectionType}.php";
            $sharedView = __DIR__ . "/../partials/sections/{$section->sectionType}.php";
            $view = is_file($yummyView) ? $yummyView : (is_file($sharedView) ? $sharedView : null);
            if ($view) {
                $data = $section->data;
                include $view;
            }

            if (!$renderedHow && in_array($section->sectionType, ['about_section','about_us'], true) && !empty($howItWorks)) {
                $renderedHow = true;
                $steps = $howItWorks;
                include __DIR__ . '/sections/how_it_works_group.php';
            }
        }
    ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
