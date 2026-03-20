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

                        <h1 class="h3 auth-title">Welcome back</h1>
                        <p class="auth-subtitle mb-4">Sign in to manage your tickets and profile.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/login" class="vstack gap-3 auth-actions">
                              <div>
                                    <label class="form-label" for="identifier">Email or username</label>
                                    <input class="form-control" id="identifier" name="identifier"
                                          value="<?= htmlspecialchars($old['identifier'] ?? '') ?>" required
                                          autocomplete="username">
                              </div>

                              <div>
                                    <label class="form-label" for="password">Password</label>
                                    <input class="form-control" id="password" type="password" name="password" required
                                          autocomplete="current-password">
                              </div>

                              <button class="btn btn-primary" type="submit">Login</button>

                              <div class="auth-links">
                                    <a class="auth-link" href="/forgetPassword">Forgot password?</a>
                                    <a class="auth-link" href="/register">Create an account</a>
                              </div>
                        </form>

                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
