<?php

use App\Enum\UserRole;

/** @var \App\ViewModels\UserViewModel $model */

$title = $model->title;
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4" style="max-width:760px;">
      <h1 class="h3 mb-3">Create user</h1>

      <?php require __DIR__ . '/../shared/alerts.php'; ?>

      <form method="post" action="/users/create" class="vstack gap-3">
            <div>
                  <label class="form-label">Role</label>
                  <select class="form-select" name="role">
                        <?php foreach (UserRole::cases() as $role): ?>
                              <?php $r = $role->value; ?>
                              <option value="<?= $r ?>" <?= (($model->role ?? UserRole::Visitor->value) === $r) ? 'selected' : '' ?>>
                                    <?= ucfirst($r) ?>
                              </option>
                        <?php endforeach; ?>
                  </select>
            </div>

            <div class="row g-3">
                  <div class="col-12 col-md-6">
                        <label class="form-label">Name</label>
                        <input class="form-control" name="name" value="<?= htmlspecialchars($model->name ?? '') ?>" required>
                  </div>
                  <div class="col-12 col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" name="email" value="<?= htmlspecialchars($model->email ?? '') ?>" required>
                  </div>
            </div>

            <div class="row g-3">
                  <div class="col-12 col-md-6">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                  </div>
                  <div class="col-12 col-md-6">
                        <label class="form-label">Phone</label>
                        <input class="form-control" name="phone" value="<?= htmlspecialchars($model->phone ?? '') ?>">
                  </div>
            </div>

            <div>
                  <label class="form-label">Address</label>
                  <input class="form-control" name="address" value="<?= htmlspecialchars($model->address ?? '') ?>">
            </div>

            <div class="d-flex gap-2">
                  <button class="btn btn-primary" type="submit">Create</button>
                  <a class="btn btn-outline-secondary" href="/users">Back</a>
            </div>
      </form>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>