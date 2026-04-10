<?php

/**
 * @var \App\ViewModels\UsersViewModel $model
 * @var string $csrfToken
 */

$title = $model->title;
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$role = trim((string) ($model->role ?? ''));
$name = trim((string) ($model->name ?? ''));
$username = trim((string) ($model->username ?? ''));
$email = trim((string) ($model->email ?? ''));
$phone = trim((string) ($model->phone ?? ''));
$address = trim((string) ($model->address ?? ''));
$profileImagePath = trim((string) ($model->profileImagePath ?? ''));

$parts = preg_split('/\s+/', $name !== '' ? $name : 'User');
$initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
$initials = trim($initials) !== '' ? trim($initials) : 'U';
?>

<main class="container py-4">
      <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                  <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 mb-3">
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
                              <div class="row g-4 align-items-start">
                                    <div class="col-12 col-md-3 text-center">
                                          <?php if ($profileImagePath !== ''): ?>
                                          <img src="<?= htmlspecialchars($profileImagePath) ?>" alt="Profile picture"
                                                class="img-fluid rounded-circle border mb-3" width="160" height="160">
                                          <?php else: ?>
                                          <div class="rounded-circle border d-inline-flex align-items-center justify-content-center bg-light px-4 py-4 fs-1 fw-bold mb-3">
                                                <?= htmlspecialchars($initials) ?>
                                          </div>
                                          <div class="text-secondary small mt-2">No photo yet</div>
                                          <?php endif; ?>

                                          <form method="post" action="/profile/image" enctype="multipart/form-data" class="vstack gap-2 mt-3 text-start">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <label class="form-label mb-0" for="profile_image">Upload profile image</label>
                                                <input class="form-control" id="profile_image" type="file" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif" required>
                                                <button class="btn btn-outline-primary btn-sm" type="submit">Save image</button>
                                          </form>
                                    </div>

                                    <div class="col-12 col-md-9">
                                          <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                      <div class="text-secondary small">Name</div>
                                                      <div class="fw-semibold"><?= htmlspecialchars($name !== '' ? $name : '-') ?></div>
                                                </div>

                                                <div class="col-12 col-md-6">
                                                      <div class="text-secondary small">Username</div>
                                                      <div class="fw-semibold"><?= htmlspecialchars($username !== '' ? $username : '-') ?></div>
                                                </div>

                                                <div class="col-12 col-md-6">
                                                      <div class="text-secondary small">Email</div>
                                                      <div class="fw-semibold"><?= htmlspecialchars($email !== '' ? $email : '-') ?></div>
                                                </div>

                                                <div class="col-12 col-md-6">
                                                      <div class="text-secondary small">Phone</div>
                                                      <div class="fw-semibold"><?= htmlspecialchars($phone !== '' ? $phone : '-') ?></div>
                                                </div>

                                                <div class="col-12">
                                                      <div class="text-secondary small">Address</div>
                                                      <div class="fw-semibold"><?= htmlspecialchars($address !== '' ? $address : '-') ?></div>
                                                </div>
                                          </div>

                                          <hr class="my-4">

                                          <div class="border rounded-4 p-4">
                                                <div class="d-flex flex-column flex-lg-row align-items-start justify-content-between gap-3 mb-4">
                                                      <div>
                                                            <h2 class="h5 mb-2">Account actions</h2>
                                                            <p class="text-secondary small mb-0">Manage profile details, email, and password in separate forms so each change stays clear and secure.</p>
                                                      </div>
                                                </div>

                                                <div class="d-flex gap-2 flex-wrap">
                                                      <a class="btn btn-outline-secondary" href="/">Back to home</a>
                                                      <a class="btn btn-outline-dark" href="/profile/edit">Edit details</a>
                                                      <a class="btn btn-outline-primary" href="/changeEmail">Change email</a>
                                                      <a class="btn btn-primary" href="/changePassword">Change password</a>
                                                      <form method="post" action="/logout" class="m-0">
                                                            <button class="btn btn-outline-danger" type="submit">Logout</button>
                                                      </form>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
