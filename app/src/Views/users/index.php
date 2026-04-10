<?php

/**
 * @var \App\ViewModels\Admin\UserAdminIndexViewModel $viewModel
 * @var string $csrfToken
 */

$title = $viewModel->title;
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

      <div class="card shadow-sm mb-4">
            <div class="card-body">
                  <form method="get" action="/users" class="row g-3 align-items-end">
                        <div class="col-12 col-lg-4">
                              <label class="form-label">Search</label>
                              <input class="form-control" type="text" name="search"
                                    value="<?= htmlspecialchars($viewModel->search, ENT_QUOTES, 'UTF-8') ?>"
                                    placeholder="Search by name, username, or email">
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                              <label class="form-label">Role</label>
                              <select class="form-select" name="role">
                                    <?php foreach ($viewModel->roleOptions as $option): ?>
                                    <option value="<?= htmlspecialchars($option->value, ENT_QUOTES, 'UTF-8') ?>" <?= $option->selected ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($option->label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endforeach; ?>
                              </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                              <label class="form-label">Verification</label>
                              <select class="form-select" name="verification">
                                    <?php foreach ($viewModel->verificationOptions as $option): ?>
                                    <option value="<?= htmlspecialchars($option->value, ENT_QUOTES, 'UTF-8') ?>" <?= $option->selected ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($option->label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endforeach; ?>
                              </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                              <label class="form-label">Sort by</label>
                              <select class="form-select" name="sort_by">
                                    <?php foreach ($viewModel->sortByOptions as $option): ?>
                                    <option value="<?= htmlspecialchars($option->value, ENT_QUOTES, 'UTF-8') ?>" <?= $option->selected ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($option->label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endforeach; ?>
                              </select>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                              <label class="form-label">Direction</label>
                              <select class="form-select" name="sort_direction">
                                    <?php foreach ($viewModel->sortDirectionOptions as $option): ?>
                                    <option value="<?= htmlspecialchars($option->value, ENT_QUOTES, 'UTF-8') ?>" <?= $option->selected ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($option->label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endforeach; ?>
                              </select>
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2">
                              <button class="btn btn-dark btn-sm" type="submit">Apply filters</button>
                              <a class="btn btn-outline-secondary btn-sm" href="/users">Reset</a>
                              <div class="ms-auto text-secondary small align-self-center">
                                    <?= (int) $viewModel->totalCount ?> user(s) found
                              </div>
                        </div>
                  </form>
            </div>
      </div>

      <div class="table-responsive">
            <table class="table table-striped table-sm align-middle users-table">
                  <thead>
                        <tr>
                              <th>ID</th>
                              <th>Role</th>
                              <th>Name</th>
                              <th>Username</th>
                              <th>Email</th>
                              <th>Registered</th>
                              <th>Verification</th>
                              <th>Actions</th>
                        </tr>
                  </thead>
                  <tbody>
                        <?php if ($viewModel->rows === []): ?>
                              <tr>
                                    <td colspan="8" class="text-center text-secondary py-4">No users match the current filters.</td>
                              </tr>
                        <?php endif; ?>

                        <?php foreach ($viewModel->rows as $row): ?>
                              <tr>
                                    <td><?= $row->id ?></td>
                                    <td><?= htmlspecialchars($row->role, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row->username, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row->email, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row->registrationDate, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                          <span class="badge <?= $row->isVerified ? 'text-bg-success' : 'text-bg-warning' ?>">
                                                <?= htmlspecialchars($row->verificationLabel, ENT_QUOTES, 'UTF-8') ?>
                                          </span>
                                    </td>
                                    <td class="d-flex flex-column flex-sm-row gap-2 align-items-stretch align-items-sm-center users-actions">
                                          <a class="btn btn-outline-primary btn-sm"
                                                href="<?= htmlspecialchars($row->editUrl, ENT_QUOTES, 'UTF-8') ?>">Edit</a>
                                          <form method="post" action="<?= htmlspecialchars($row->deleteUrl, ENT_QUOTES, 'UTF-8') ?>" class="m-0"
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
