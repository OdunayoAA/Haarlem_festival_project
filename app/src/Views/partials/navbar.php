<?php

use App\Enum\UserRole;

$authUser = $_SESSION['user'] ?? null;
$authRole = $authUser['role'] ?? null;

function isRole(?string $r, UserRole $need): bool
{
      return $r !== null && $r === $need->value;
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
                                    <a class="dropdown__item" href="/yummy">YUMMY</a>
                                    <a class="dropdown__item" href="/food">HISTORY</a>
                                    <a class="dropdown__item" href="/events/jazz">JAZZ</a>
                                    <a class="dropdown__item" href="/events/dance">DANCE</a>
                                    <a class="dropdown__item" href="/events/stories">STORY</a>
                              </div>
                        </div>


                        <div class="dropdown">
                              <button class="dropdown__btn">
                                    <img class="dropdown-icon" src="/assets/media/language-icon.svg" alt="Language icon">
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

                                    <div class="dropdown">
                                          <button class="dropdown__btn" type="button">
                                                Account <span class="dropdown__caret" aria-hidden="true">▾</span>
                                          </button>

                                          <div class="dropdown-content" aria-label="Account">
                                                <a class="dropdown__item" href="/profile">Profile</a>
                                                <?php if (isRole($authRole, UserRole::Admin)): ?>
                                                      <a class="dropdown__item" role="menuitem" href="/users">Manage users</a>
                                                      <a class="dropdown__item" href="/admin/homepage">Edit homepage</a>
                                                      <a class="dropdown__item" href="/admin/story">Edit story</a>
                                                <?php endif; ?>
                                                <form method="post" action="/logout" class="logout__form"
                                                      onsubmit="return confirm('Logout now?');">
                                                      <button class="dropdown__item" type="submit">Logout</button>
                                                </form>
                                          </div>
                                    </div>

                              <?php else: ?>
                                    <a class="link link--quiet <?= navActive('/login') ? 'is-active' : '' ?>" href="/login">Log
                                          in</a>
                                    <a class="link link--quiet <?= navActive('/register') ? 'is-active' : '' ?>" href="/register">Sign
                                          up</a>
                              <?php endif; ?>
                        </div>
                  </nav>
            </div>
      </div>
</div>