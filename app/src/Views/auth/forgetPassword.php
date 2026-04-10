<?php

/** @var \App\ViewModels\AuthViewModel $model */


$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4 flex-grow-1">
      <div class="auth-wrap">
            <div class="card auth-card">
                  <div class="auth-body">
                        <h1 class="h3 auth-title">Forgot your password?</h1>
                        <p class="auth-subtitle mb-4">Enter your email and we’ll send you a reset link.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/forgetPassword" class="vstack gap-3 auth-actions">
                              <div>
                                    <label class="form-label" for="email">Email</label>
                                    <input class="form-control" id="email" type="email" name="email" required
                                          autocomplete="email">
                              </div>

                              <button class="btn btn-primary" type="submit">Send reset link</button>

                              <div class="auth-links">
                                    <a class="auth-link" href="/login">Back to login</a>
                                    <a class="auth-link" href="/register">Create an account</a>
                              </div>
                        </form>

                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
