<?php
/**
 * partials/page_sections.php
 *
 * Shared section renderer — include this in any page view.
 *
 * Expects:
 *   $page        — Page model with ->sections array
 *   $viewFolder  — e.g. 'yummy', 'jazz', 'home'
 *
 * Resolution order for each section partial:
 *   1. Views/pageSections/{viewFolder}/{section_type}.php  — event-specific (consolidated structure)
 *   2. Views/partials/sections/{section_type}.php          — shared across all events
 *   3. Skip silently
 *
 * NOTE: All view data (config and enriched) is available directly on $section->propertyName
 *       Views should NOT access $data directly.
 */

if (empty($page) || empty($page->sections)) {
    // Exit silently if page or sections are not available
    return;
}

$renderedYummyHiwGroup = false;

foreach ($page->sections as $section):
    $type = $section->sectionType;

    // Special handling: bundle all Yummy how_it_works steps into one row section.
    if ($viewFolder === 'yummy' && $type === 'how_it_works') {
        if ($renderedYummyHiwGroup) {
            continue;
        }
        $steps = array_values(array_filter(
            $page->sections,
            static fn($s) => ($s->sectionType ?? '') === 'how_it_works'
        ));
        $groupView = __DIR__ . '/../pageSections/yummy/how_it_works_group.php';
        if (is_file($groupView)) {
            include $groupView;
        }
        $renderedYummyHiwGroup = true;
        continue;
    }

    $specificView = __DIR__ . "/../pageSections/{$viewFolder}/{$type}.php";
    $sharedView   = __DIR__ . "/sections/{$type}.php";

    $view = is_file($specificView) ? $specificView
          : (is_file($sharedView)  ? $sharedView
          : null);

    if ($view) {
        include $view;
    }

endforeach;
