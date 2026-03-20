<?php

/** @var \App\ViewModels\Shared\ErrorViewModel|null $viewModel */

$errorTitle = $viewModel?->title ?? 'Error';
$errorMessage = $viewModel?->message ?? ($ViewBag['error'] ?? 'Unknown error');
$statusCode = $viewModel?->statusCode ?? http_response_code();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars((string) $errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php if (is_int($statusCode) && $statusCode > 0): ?>
        <p>Status code: <?= htmlspecialchars((string) $statusCode, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
