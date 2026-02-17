<?php
$authUser = $_SESSION['user'] ?? null;
$authRole = $authUser['role'] ?? null;

function isRole(?string $r, string $need): bool
{
    return $r !== null && $r === $need;
}

function currentPath(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    return strtok($uri, '?') ?: '/';
}

function navActive(string $href): bool
{
    $p = currentPath();
    if ($href === '/' && $p === '/') return true;
    if ($href !== '/' && str_starts_with($p, $href)) return true;
    return false;
}

function initials(?string $nameOrEmail): string
{
    $s = trim((string)$nameOrEmail);
    if ($s === '') return 'U';
    $parts = preg_split('/\s+/', $s);
    if (count($parts) >= 2) return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    return strtoupper(substr($s, 0, 1));
}

function userLabel(array $u, ?string $role): string
{
    $email = (string)($u['email'] ?? '');
    $r = (string)($role ?? '');
    return $r !== '' ? ($email . ' (' . $r . ')') : $email;
}

$displayName = (string)($authUser['name'] ?? '') ?: (string)($authUser['email'] ?? '');
$avatarText  = initials($displayName);
$roleText    = strtoupper((string)$authRole);
?>

<a class="skip-link visually-hidden-focusable d-block p-2" href="#mainContent">Skip to main content</a>

<nav class="navbar navbar-expand-lg border-bottom sticky-top" aria-label="Main navigation">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="/" aria-label="Haarlem Festival home">
            <span class="brand-badge" aria-hidden="true">🎉</span>
            Haarlem Festival
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">

                <?php if ($authUser): ?>
                <?php $active = navActive('/profile'); ?>
                <li class="nav-item">
                    <a class="nav-link <?= $active ? 'active' : '' ?>" href="/profile"
                        <?= $active ? 'aria-current="page"' : '' ?>>
                        Profile
                    </a>
                </li>

                <?php if (isRole($authRole, 'admin')): ?>
                <!-- Admin: Homepage CMS -->
                <?php $active = navActive('/admin/homepage'); ?>
                <li class="nav-item">
                    <a class="nav-link <?= $active ? 'active' : '' ?>" href="/admin/homepage"
                        <?= $active ? 'aria-current="page"' : '' ?>>
                        Edit homepage
                    </a>
                </li>

                <?php $active = navActive('/users'); ?>
                <li class="nav-item">
                    <a class="nav-link <?= $active ? 'active' : '' ?>" href="/users"
                        <?= $active ? 'aria-current="page"' : '' ?>>
                        Manage users
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>

            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($authUser): ?>

                <span class="badge text-bg-secondary d-none d-lg-inline">
                    <?= htmlspecialchars($roleText) ?>
                </span>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown" type="button" aria-haspopup="true" aria-label="Account menu">
                        <span class="avatar" aria-hidden="true"><?= htmlspecialchars($avatarText) ?></span>
                        <span class="d-none d-md-inline"><?= htmlspecialchars(userLabel($authUser, $authRole)) ?></span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2">
                            <div class="small text-secondary">Signed in as</div>
                            <div class="fw-semibold"><?= htmlspecialchars((string)($authUser['email'] ?? '')) ?></div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li><a class="dropdown-item" href="/profile">Profile</a></li>

                        <?php if (isRole($authRole, 'admin')): ?>
                        <li><a class="dropdown-item" href="/admin/homepage">Edit homepage</a></li>
                        <li><a class="dropdown-item" href="/users">Manage users</a></li>
                        <?php endif; ?>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form method="post" action="/logout" class="m-0" onsubmit="return confirm('Logout now?');">
                                <button class="dropdown-item text-danger" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>

                <?php else: ?>
                <a class="btn btn-outline-primary btn-sm" href="/login">Login</a>
                <a class="btn btn-primary btn-sm d-none d-md-inline" href="/register">Sign up</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</nav>