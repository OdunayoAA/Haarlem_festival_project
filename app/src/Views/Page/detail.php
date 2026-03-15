<?php
/**
 * Unified detail page template
 * Used by: /yummy/{slug}, /jazz/{slug}, /stories/{slug}, /dance/{slug}, /history/{slug}
 * 
 * Variables from controller:
 *   $page        - Page model with sections
 *   $viewFolder  - Event folder (yummy, jazz, story, dance, history)
 *   $title       - Page title
 */

$title      = $title ?? ($page->title ?? 'Haarlem Festival');
$viewFolder = $viewFolder ?? 'home';

// Load event-specific CSS
$css = match($viewFolder) {
    'home'    => '/css/style.css',
    'yummy'   => '/css/yummy/detailPage.css',
    'jazz'    => '/css/jazz/detail.css',
    'story'   => '/css/story/detailPage.css',
    'dance'   => '/css/dance/dance.css',
    'history' => '/css/style.css',
    default   => '/css/style.css',
};

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
