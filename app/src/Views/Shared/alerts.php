<?php
$success = \App\Framework\TempData::get('success');
$error = (string)($ViewBag['error'] ?? '');
?>

<?php if ($success): ?>
  <div
    class="alert alert-success"
    role="status"
    aria-live="polite"
    aria-atomic="true"
    tabindex="-1"
  >
    <?= htmlspecialchars($success) ?>
  </div>
<?php endif; ?>

<?php if ($error !== ''): ?>
  <div
    class="alert alert-danger"
    role="alert"
    aria-live="assertive"
    aria-atomic="true"
    tabindex="-1"
  >
    <?= htmlspecialchars($error) ?>
  </div>
<?php endif; ?>
