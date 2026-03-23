<?php

/** @var \App\ViewModels\AuthViewModel $model */
/** @var string $csrfToken */

$title = $model->title;
$css = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$old = $model->old;
?>

<main class="container py-4 flex-grow-1">
      <div class="auth-wrap">
            <div class="card auth-card">
                  <div class="auth-body">
                        <div class="auth-meta">
                              <span class="badge text-bg-primary">Account security</span>
                        </div>

                        <h1 class="h3 auth-title">Change password</h1>
                        <p class="auth-subtitle mb-4">Enter your current password, choose a new password, and confirm it. We will then send you an email link to verify the change.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/changePassword" class="vstack gap-3 auth-actions" autocomplete="off">
                              <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

                              <div>
                                    <label class="form-label" for="current_password">Current password</label>
                                    <input class="form-control" id="current_password" type="password" name="current_password" required autocomplete="current-password">
                              </div>

                              <div>
                                    <label class="form-label" for="new_password">New password</label>
                                    <input class="form-control" id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password">
                              </div>

                              <div>
                                    <label class="form-label" for="confirm_password">Confirm new password</label>
                                    <input class="form-control" id="confirm_password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
                              </div>

                              <button class="btn btn-primary" type="submit">Request password change</button>

                              <div class="auth-links">
                                    <a class="auth-link" href="/profile">Back to profile</a>
                              </div>
                        </form>
                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
