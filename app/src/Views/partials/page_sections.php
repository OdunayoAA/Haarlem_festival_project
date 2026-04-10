<?php
// partials/page_sections.php //
// Shared section renderer. //
// Expects: //
// $page //
// $viewFolder //
// $viewModel //

if (empty($viewModel->sections)) {
    return;
}

$sections = $viewModel->sections;
$renderedYummyHiwGroup = false;
$renderedHomeExploreGroup = false;
$renderedHomeNightlifeGroup = false;

foreach ($sections as $section):
    $type = $section->sectionType;

    // This keeps the Yummy how-it-works cards grouped into one shared block. //
    if ($viewFolder === 'yummy' && $type === 'how_it_works') {
        if ($renderedYummyHiwGroup) {
            continue;
        }

        $steps = array_values(array_filter(
            $sections,
            static fn($candidate) => ($candidate->sectionType ?? '') === 'how_it_works'
        ));
        $groupView = __DIR__ . '/../pageSections/yummy/how_it_works_group.php';

        if (is_file($groupView)) {
            include $groupView;
        }

        $renderedYummyHiwGroup = true;
        continue;
    }

    // This groups the homepage explore block with its four tile sections. //
    if ($viewFolder === 'home' && $type === 'explore') {
        if ($renderedHomeExploreGroup) {
            continue;
        }

        $specificView = __DIR__ . '/../pageSections/home/explore.php';
        if (is_file($specificView)) {
            include $specificView;
        }

        $renderedHomeExploreGroup = true;
        continue;
    }

    if ($viewFolder === 'home' && in_array($type, ['explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d'], true)) {
        continue;
    }

    // This keeps the homepage jazz and dance cards inside one shared nightlife block. //
    if ($viewFolder === 'home' && $type === 'jazz_card') {
        if ($renderedHomeNightlifeGroup) {
            continue;
        }

        $specificView = __DIR__ . '/../pageSections/home/nightlife.php';
        if (is_file($specificView)) {
            include $specificView;
        }

        $renderedHomeNightlifeGroup = true;
        continue;
    }

    if ($viewFolder === 'home' && $type === 'dance_card') {
        continue;
    }

    $specificView = __DIR__ . "/../pageSections/{$viewFolder}/{$type}.php";
    $sharedView = __DIR__ . "/sections/{$type}.php";

    $view = is_file($specificView)
        ? $specificView
        : (is_file($sharedView) ? $sharedView : null);

    if ($view !== null) {
        include $view;
    }
endforeach;
