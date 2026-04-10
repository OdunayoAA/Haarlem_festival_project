<?php

/** @var \App\ViewModels\AuthViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$token = $model->token;
?>

<main class="container py-4 flex-grow-1">
      <div class="auth-wrap">
            <div class="card auth-card">
                  <div class="auth-body">

                        <div class="auth-meta">
                              <span class="badge text-bg-primary">Set a new password</span>
                        </div>

                        <h1 class="h3 auth-title">Reset password</h1>
                        <p class="auth-subtitle mb-4">Choose a new password for your account.</p>

                        <?php require __DIR__ . '/../shared/alerts.php'; ?>

                        <form method="post" action="/resetPassword" class="vstack gap-3 auth-actions"
                              autocomplete="off">
                              <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

                              <div>
                                    <label class="form-label" for="password">New password</label>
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
                                    <div id="matchHint" class="form-text"></div>
                              </div>

                              <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="togglePw">
                                    <label class="form-check-label" for="togglePw">Show passwords</label>
                              </div>

                              <button class="btn btn-primary" type="submit">Reset password</button>

                              <div class="auth-links">
                                    <a class="auth-link" href="/login">Back to login</a>
                                    <a class="auth-link" href="/register">Create an account</a>
                              </div>
                        </form>

                  </div>
            </div>
      </div>
</main>

<script>
(function() {
      const pw = document.getElementById('password');
      const cf = document.getElementById('confirm');
      const hint = document.getElementById('matchHint');
      const toggle = document.getElementById('togglePw');
      if (!pw || !cf || !hint || !toggle) return;

      function updateMatch() {
            if (!cf.value) {
                  hint.textContent = '';
                  hint.className = 'form-text';
                  return;
            }
            const ok = pw.value === cf.value;
            hint.textContent = ok ? 'Passwords match.' : 'Passwords do not match.';
            hint.className = ok ? 'form-text text-success' : 'form-text text-danger';
      }

      toggle.addEventListener('change', function() {
            const t = this.checked ? 'text' : 'password';
            pw.type = t;
            cf.type = t;
      });

      pw.addEventListener('input', updateMatch);
      cf.addEventListener('input', updateMatch);
})();
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
