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

                        <h1 class="h3 auth-title">Sign up</h1>
                        <p class="auth-subtitle mb-4">Create an account to book and manage tickets.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/register" class="vstack gap-3 auth-actions">
                              <div>
                                    <label class="form-label" for="name">Full name</label>
                                    <input class="form-control" id="name" name="name"
                                          value="<?= htmlspecialchars($old['name'] ?? '') ?>" required
                                          autocomplete="name">
                              </div>

                              <div>
                                    <label class="form-label" for="username">Username</label>
                                    <input class="form-control" id="username" name="username"
                                          value="<?= htmlspecialchars($old['username'] ?? '') ?>" required
                                          autocomplete="username">
                                    <div class="form-text">Use letters, numbers, dots, underscores, or hyphens.</div>
                              </div>

                              <div>
                                    <label class="form-label" for="email">Email</label>
                                    <input class="form-control" id="email" type="email" name="email"
                                          value="<?= htmlspecialchars($old['email'] ?? '') ?>" required
                                          autocomplete="email">
                              </div>

                              <div>
                                    <label class="form-label" for="phone">Phone</label>
                                    <input class="form-control" id="phone" name="phone"
                                          value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required
                                          autocomplete="tel">
                              </div>

                              <div>
                                    <label class="form-label" for="address">Address</label>
                                    <input class="form-control" id="address" name="address"
                                          value="<?= htmlspecialchars($old['address'] ?? '') ?>" required
                                          autocomplete="street-address">
                              </div>

                              <div>
                                    <label class="form-label" for="password">Password</label>
                                    <input class="form-control" id="password" type="password" name="password" required
                                          minlength="8" autocomplete="new-password"
                                          pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$"
                                          title="Min 8 chars, include at least 1 uppercase, 1 lowercase, 1 number, and 1 symbol.">
                                    <div class="form-text">
                                          Min 8 chars, include: uppercase, lowercase, number, and a symbol.
                                    </div>
                              </div>

                              <div>
                                    <label class="form-label" for="confirm">Confirm password</label>
                                    <input class="form-control" id="confirm" type="password" name="confirm" required
                                          minlength="8" autocomplete="new-password">
                              </div>

                              <input type="hidden" name="captcha_token" value="<?= htmlspecialchars($model->captchaToken) ?>">
                              <div>
                                    <label class="form-label" for="captcha_answer">Captcha</label>
                                    <div class="form-text mb-2"><?= htmlspecialchars($model->captchaQuestion) ?></div>
                                    <input class="form-control" id="captcha_answer" name="captcha_answer" required
                                          inputmode="numeric" autocomplete="off">
                              </div>

                              <button class="btn btn-primary" type="submit">Create account</button>

                              <div class="auth-links">
                                    <a class="auth-link" href="/login">Already have an account? Login</a>
                                    <a class="auth-link" href="/forgetPassword">Forgot password?</a>
                              </div>
                        </form>

                  </div>
            </div>
      </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
