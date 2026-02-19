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

<div class="nav">
      <div class="nav__inner">

            <a class="logo-action" href="/">
                  <div class="whole-logo">
                        <div class="logo-background-bulb">
                              <div class="logo-area">
                                    <img class="sword" src="/assets/media/logo.svg" alt="F1 Info Hub logo">
                              </div>
                        </div>
                        <div class="logo-text">The Festival</div>
                  </div>
            </a>

            <div class="nav__right">
                  <nav class="menu" aria-label="Primary navigation">

                        <a class="link <?= navActive('/') ? 'is-active' : '' ?>" href="/">Home</a>
                        <a class="link <?= navActive('/agenda') ? 'is-active' : '' ?>" href="/agenda">Agenda</a>

                        <div class="dropdown">
                              <button class="dropdown__btn" type="button">
                                    Events <span class="dropdown__caret" aria-hidden="true">▾</span>
                              </button>

                              <div class="dropdown-content" aria-label="Events">
                                    <a class="dropdown__item" href="/events/music">YUMMY</a>
                                    <a class="dropdown__item" href="/events/food">HISTORY</a>
                                    <a class="dropdown__item" href="/events/history">JAZZ</a>
                                    <a class="dropdown__item" href="/events/history">DANCE</a>
                                    <a class="dropdown__item" href="/events/history">STORY</a>
                              </div>
                        </div>


                        <div class="dropdown">
                              <button class="dropdown__btn">
                                    <img class="dropdown-icon" src="/assets/media/language-icon.svg"
                                          alt="Language icon">
                                    <?= htmlspecialchars($currentLang ?? 'ENG') ?>
                                    <span class="dropdown__caret" aria-hidden="true">▾</span>
                              </button>

                              <div class="dropdown-content" aria-label="Language">
                                    <a class="dropdown__item" href="/lang/eng">ENG</a>
                                    <a class="dropdown__item" href="/lang/nl">NL</a>
                                    <a class="dropdown__item" href="/lang/ua">UA</a>
                              </div>
                        </div>

                        <a class="cart-action" href="/cart" aria-label="Shopping cart">
                              <div class="whole-cart">
                                    <?php if (!empty($cartCount ?? 0)): ?>
                                    <span class="cart__dot" aria-hidden="true"></span>
                                    <?php endif; ?>

                                    <img class="cart" src="/assets/media/cart.svg" alt="Cart">
                              </div>
                        </a>

                        <div class="auth">
                              <?php if ($authUser): ?>

                              <span class="role"><?= htmlspecialchars($roleText) ?></span>

                              <div class="dd" data-dd>
                                    <button class="dd__btn dd__btn--account" type="button" aria-haspopup="true"
                                          aria-expanded="false" aria-label="Account menu">
                                          <span class="avatar"
                                                aria-hidden="true"><?= htmlspecialchars($avatarText) ?></span>
                                          <span class="dd__caret" aria-hidden="true">▾</span>
                                    </button>

                                    <div class="dd__panel dd__panel--right" role="menu" aria-label="Account">
                                          <div class="dd__meta">
                                                <div class="dd__hint">Signed in as</div>
                                                <div class="dd__email">
                                                      <?= htmlspecialchars((string)($authUser['email'] ?? '')) ?></div>
                                          </div>

                                          <div class="dd__sep" aria-hidden="true"></div>

                                          <a class="dd__item" role="menuitem" href="/profile">Profile</a>

                                          <?php if (isRole($authRole, 'admin')): ?>
                                          <a class="dd__item" role="menuitem" href="/users">Manage users</a>
                                          <?php endif; ?>

                                          <div class="dd__sep" aria-hidden="true"></div>

                                          <form method="post" action="/logout" class="tf-dd__form"
                                                onsubmit="return confirm('Logout now?');">
                                                <button class="dd__item dd__item--danger" type="submit">Logout</button>
                                          </form>
                                    </div>
                              </div>

                              <?php else: ?>
                              <a class="link link--quiet <?= navActive('/login') ? 'is-active' : '' ?>"
                                    href="/login">Log in</a>
                              <a class="link link--quiet <?= navActive('/register') ? 'is-active' : '' ?>"
                                    href="/register">Sign up</a>
                              <?php endif; ?>
                        </div>
                  </nav>
            </div>
      </div>
</div>