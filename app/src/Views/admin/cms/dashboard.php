<?php

/** @var \App\ViewModels\Admin\CmsDashboardViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';
?>

<main class="cms-dashboard-page">
    <?php require __DIR__ . '/dashboard_hero.php'; ?>
    <?php require __DIR__ . '/dashboard_landing_pages.php'; ?>
    <?php require __DIR__ . '/dashboard_event_cms.php'; ?>
    <?php require __DIR__ . '/dashboard_support_data.php'; ?>
</main>

<?php require __DIR__ . '/dashboard_event_filter_script.php'; ?>
<?php require __DIR__ . '/../../partials/footer.php'; ?>
