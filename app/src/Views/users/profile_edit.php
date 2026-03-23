<?php

/** @var \App\ViewModels\UsersViewModel $model */
/** @var string $csrfToken */

$title = $model->title;
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
                <div>
                    <h1 class="h3 mb-1">Edit profile details</h1>
                    <div class="text-secondary small">Update your name, username, phone, and address here. Email and password stay in their dedicated flows.</div>
                </div>
                <a class="btn btn-outline-secondary" href="/profile">Back to profile</a>
            </div>

            <?php require __DIR__ . '/../shared/alerts.php'; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="post" action="/profile/edit" class="vstack gap-3">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="name">Name</label>
                                <input class="form-control" id="name" name="name" value="<?= htmlspecialchars($model->name ?? '') ?>" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="username">Username</label>
                                <input class="form-control" id="username" name="username" value="<?= htmlspecialchars($model->username ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="phone">Phone</label>
                                <input class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($model->phone ?? '') ?>">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" id="email" value="<?= htmlspecialchars($model->email ?? '') ?>" disabled>
                                <div class="form-text">Use the change email page to update your email address.</div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" id="address" name="address" value="<?= htmlspecialchars($model->address ?? '') ?>">
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-primary" type="submit">Save details</button>
                            <a class="btn btn-outline-secondary" href="/profile">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
