<?php
/** @var \App\Models\Page $page */
$title      = $page->title ?: 'History Event';
$css        = '/css/history/history.css';
$viewFolder = $viewFolder ?? 'history';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main>
<?php
    foreach ($page->sections as $section) {
        $data = $section->data;

        $historyView = __DIR__ . "/sections/{$section->sectionType}.php";
        $sharedView  = __DIR__ . "/../partials/sections/{$section->sectionType}.php";
        $view = is_file($historyView)
            ? $historyView
            : (is_file($sharedView) ? $sharedView : null);

        if ($view) {
            include $view;
        }
    }
?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
