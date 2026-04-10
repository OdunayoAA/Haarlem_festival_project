<?php

/** @var \App\ViewModels\AuthViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$old = $model->old;
?>

<main class="container py-4 flex-grow-1">
      <div class="auth-wrap">
            <div class="card auth-card">
                  <div class="auth-body">

                        <h1 class="h3 auth-title">Change email</h1>
                        <p class="auth-subtitle mb-4">Enter your new email and confirm with your password.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/changeEmail" class="vstack gap-3 auth-actions">
                              <div>
                                    <label class="form-label" for="email">New email</label>
                                    <input class="form-control" id="email" type="email" name="email"
                                          value="<?= htmlspecialchars($old['email'] ?? '') ?>" required
                                          autocomplete="email">
                              </div>

                              <div>
                                    <label class="form-label" for="confirm">Confirm new email</label>
                                    <input class="form-control" id="confirm" type="email" name="confirm"
                                          value="<?= htmlspecialchars($old['confirm'] ?? '') ?>" required
                                          autocomplete="email">
                              </div>

                              <div>
                                    <label class="form-label" for="password">Enter your password to confirm</label>
                                    <input class="form-control" id="password" type="password" name="password" required
                                          autocomplete="off">

                              </div>

                              <button class="btn btn-primary" type="submit">Update email</button>
                        </form>

                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
