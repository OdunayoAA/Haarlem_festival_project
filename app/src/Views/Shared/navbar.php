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
$avatarText = initials($displayName);
$roleText = strtoupper((string)$authRole);
?>

<style>
.nav-glass {
    background:
        radial-gradient(1200px circle at 10% 0%, rgba(13, 110, 253, .12), transparent 50%),
        radial-gradient(900px circle at 90% 0%, rgba(25, 135, 84, .10), transparent 55%),
        rgba(255, 255, 255, .88);
    backdrop-filter: blur(8px);
}

.brand-badge {
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(13, 110, 253, .12);
    border: 1px solid rgba(13, 110, 253, .18);
    margin-right: .5rem;
}

.nav-link.active {
    font-weight: 600;
    border-bottom: 2px solid rgba(13, 110, 253, .65);
    padding-bottom: .35rem;
}

.avatar {
    width: 28px;
    height: 28px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(0, 0, 0, .12);
    background: rgba(255, 255, 255, .9);
    font-weight: 700;
    font-size: .85rem;
}

a:focus-visible,
button:focus-visible,
.dropdown-toggle:focus-visible {
    outline: 3px solid rgba(13, 110, 253, .55);
    outline-offset: 2px;
    border-radius: 10px;
}

.skip-link.visually-hidden-focusable:focus {
    position: static !important;
    width: auto !important;
    height: auto !important;
    clip: auto !important;
    white-space: normal !important;
}
</style>

<a class="skip-link visually-hidden-focusable d-block p-2" href="#mainContent">Skip to main content</a>

<nav class="navbar navbar-expand-lg nav-glass border-bottom sticky-top" aria-label="Main navigation">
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