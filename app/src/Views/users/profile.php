<?php

/** @var \App\ViewModels\UserViewModel $model */

$title = $model->title;
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$role    = trim((string)($model->role ?? ''));
$name    = trim((string)($model->name ?? ''));
$email   = trim((string)($model->email ?? ''));
$phone   = trim((string)($model->phone ?? ''));
$address = trim((string)($model->address ?? ''));

$parts = preg_split('/\s+/', $name !== '' ? $name : 'User');
$initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
$initials = trim($initials) !== '' ? trim($initials) : 'U';

$avatarUrl = trim((string)($model->user?->avatar_url ?? ''));
?>

<main class="container py-4" style="max-width: 980px;">
      <div
            class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 mb-3">
            <div>
                  <h1 class="h3 mb-1">My profile</h1>
                  <div class="text-secondary small">Your account details</div>
            </div>

            <?php if ($role !== ''): ?>
            <span class="badge text-bg-secondary text-uppercase"><?= htmlspecialchars($role) ?></span>
            <?php endif; ?>
      </div>

      <?php require __DIR__ . '/../shared/alerts.php'; ?>

      <div class="card shadow-sm">
            <div class="card-body">
                  <div class="d-flex flex-column flex-md-row gap-4 align-items-start">

                        <div class="d-flex flex-column align-items-center" style="min-width:140px;">
                              <?php if ($avatarUrl !== ''): ?>
                              <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Profile picture"
                                    class="rounded-circle border" style="width:120px;height:120px;object-fit:cover;">
                              <?php else: ?>
                              <div class="rounded-circle border d-flex align-items-center justify-content-center"
                                    style="width:120px;height:120px;font-size:40px;font-weight:700;">
                                    <?= htmlspecialchars($initials) ?>
                              </div>
                              <div class="text-secondary small mt-2 text-center">(No photo yet)</div>
                              <?php endif; ?>
                        </div>

                        <div class="flex-grow-1 w-100">
                              <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                          <div class="text-secondary small">Name</div>
                                          <div class="fw-semibold"><?= htmlspecialchars($name !== '' ? $name : '-') ?>
                                          </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                          <div class="text-secondary small">Email</div>
                                          <div class="fw-semibold"><?= htmlspecialchars($email !== '' ? $email : '-') ?>
                                          </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                          <div class="text-secondary small">Phone</div>
                                          <div class="fw-semibold"><?= htmlspecialchars($phone !== '' ? $phone : '-') ?>
                                          </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                          <div class="text-secondary small">Address</div>
                                          <div class="fw-semibold">
                                                <?= htmlspecialchars($address !== '' ? $address : '-') ?></div>
                                    </div>
                              </div>

                              <hr class="my-4">

                              <div class="d-flex gap-2 flex-wrap">
                                    <a class="btn btn-outline-secondary" href="/">Back to home</a>

                                    <a class="btn btn-outline-primary" href="/changeEmail">Change email</a>

                                    <form method="post" action="/logout" class="m-0">
                                          <button class="btn btn-outline-danger" type="submit">Logout</button>
                                    </form>
                              </div>

                        </div>
                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>