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

// Fallback: infer view folder from URL if not set (e.g., /yummy/...).
$uriPath = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';
if ($viewFolder === 'home') {
    if (str_starts_with($uriPath, '/yummy')) {
        $viewFolder = 'yummy';
    } elseif (str_starts_with($uriPath, '/jazz')) {
        $viewFolder = 'jazz';
    } elseif (str_starts_with($uriPath, '/dance')) {
        $viewFolder = 'dance';
    } elseif (str_starts_with($uriPath, '/history')) {
        $viewFolder = 'history';
    }
    elseif (str_starts_with($uriPath, '/stories')) {
        $viewFolder = 'story';
    }
}

// Load event-specific CSS
$css = match($viewFolder) {
    'home'    => '/css/style.css',
    'yummy'   => '/css/yummy/detailPage.css',
    'jazz'    => '/css/jazz/detail.css',
    'story'   => '/css/story/detailPage.css',
    'dance'   => '/css/dance/dance.css',
    'history' => ['/css/history/history.css', '/css/history/history-detail.css'],
    default   => '/css/style.css',
};

// Main class per page - it is used in order to provide the exact css file the page needs
$mainClass = match($viewFolder) {
    'jazz'    => 'jazz-detail',
    'yummy'   => 'yummy-detail',
    'story'   => 'story-detail',
    'dance'   => 'dance-detail',
    'history' => 'history-detail',
    'home'    => 'homepage',
    default   => 'flex-grow-1',
};

// Ensure Yummy detail CSS is used when URL indicates it, even if viewFolder was unset upstream.
if (str_starts_with($uriPath, '/yummy')) {
    $css = '/css/yummy/detailPage.css';
    $mainClass = 'yummy-detail';
    $viewFolder = 'yummy';
}

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="<?= $mainClass ?>" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>