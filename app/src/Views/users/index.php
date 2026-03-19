<?php

/** @var \App\ViewModels\UserViewModel $model */
/** @var string $csrfToken */

$title = $model->title;
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4">
      <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <h1 class="h3 m-0">Users</h1>
            <a class="btn btn-outline-secondary btn-sm ms-auto" href="/admin/cms">Open CMS dashboard</a>
            <a class="btn btn-primary btn-sm" href="/users/create">Create user</a>
      </div>

      <?php require __DIR__ . '/../shared/alerts.php'; ?>

      <div class="table-responsive">
            <table class="table table-striped table-sm align-middle users-table">
                  <thead>
                        <tr>
                              <th>ID</th>
                              <th>Role</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Actions</th>
                        </tr>
                  </thead>
                  <tbody>
                        <?php foreach (($model->users ?? []) as $u): ?>
                              <tr>
                                    <td><?= (int)$u->id ?></td>
                                    <td><?= htmlspecialchars($u->role ?? '') ?></td>
                                    <td><?= htmlspecialchars($u->name ?? '') ?></td>
                                    <td><?= htmlspecialchars($u->email ?? '') ?></td>
                                    <td
                                          class="d-flex flex-column flex-sm-row gap-2 align-items-stretch align-items-sm-center users-actions">
                                          <a class="btn btn-outline-primary btn-sm"
                                                href="/users/<?= (int)$u->id ?>/edit">Edit</a>
                                          <form method="post" action="/users/<?= (int)$u->id ?>/delete" class="m-0"
                                                onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                          </form>
                                    </td>
                              </tr>
                        <?php endforeach; ?>
                  </tbody>
            </table>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
