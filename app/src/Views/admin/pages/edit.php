<?php 
require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php'; 
?>


<div class="container py-4">
      <h1 class="mb-4">Edit Page #<?= (int) $page['id'] ?></h1>

      <form method="post" action="/admin/pages/<?= (int) $page['id'] ?>/update">
            <?php //csrf_field(); ?>

            <?php require __DIR__ . '/_form.php'; ?>

            <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">Save Changes</button>
                  <a href="/admin/pages" class="btn btn-outline-secondary">Cancel</a>
            </div>
      </form>
</div>

<?php require __DIR__ . '/../../partials/footer.php'; ?>