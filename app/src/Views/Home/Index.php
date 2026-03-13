<?php
/** @var \App\Models\Page $page */
/** @var \App\Models\PageSection[] $sections */

$title = ($page->title ?? 'Home') . ' – Haarlem Festival';
$css   = '/css/homepage/index.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php foreach ($sections as $section):
        $basePath = __DIR__ . '/sections/' . $section->section_type . '.php';
        if (is_file($basePath)) {
            include $basePath;
            continue;
        }
        // fallback minimal render
        ?>
        <!-- <section class="py-4">
            <div class="container">
                <?php if (!empty($section->title)): ?>
                    <h3 class="fw-bold mb-2"><?= htmlspecialchars($section->title) ?></h3>
                <?php endif; ?>
                <?php if (!empty($section->image_url ?? '')): ?>
                    <div class="mb-3">
                        <img src="<?= htmlspecialchars($section->image_url) ?>" alt="<?= htmlspecialchars($section->title ?? '') ?>" class="img-fluid rounded-3">
                    </div>
                <?php endif; ?>
                <?php if (!empty($section->content)): ?>
                    <div class="text-muted mb-2"><?= $section->content ?></div>
                <?php endif; ?>
            </div>
        </section> -->
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
