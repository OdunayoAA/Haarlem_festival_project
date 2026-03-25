<?php
/**
 * Unified landing page template
 * Used by: /yummy, /jazz, /stories, /dance, /history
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
    'home'    => '/css/homepage/index.css',
    'yummy'   => '/css/yummy/homePage.css',
    'jazz'    => '/css/jazz/jazz.css',
    'story'   => '/css/story/homePage.css',
    'dance'   => '/css/dance/dance.css',
    'history' => '/css/history/history.css',
    default   => '/css/style.css',
};

// Main class per page - it is used in order to provide the exact css file the page needs
$mainClass = match($viewFolder) {
    'jazz'    => 'jazz',
    'yummy'   => 'yummy',
    'story'   => 'story',
    'dance'   => 'dance',
    'history' => 'history',
    'home'    => 'homepage',
    default   => 'flex-grow-1',
};

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="<?= htmlspecialchars($mainClass) ?>" id="mainContent" tabindex="-1">
      <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
