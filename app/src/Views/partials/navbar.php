<?php

use App\Enum\UserRole;

$menuItem = [
      '/yummy' => 'YUMMY',
      '/history' => 'HISTORY',
      '/jazz' => 'JAZZ',
      '/dance' => 'DANCE',
      '/stories' => 'STORY',
];

$language = [
      '/lang/en' => 'ENG',
      '/lang/nl' => 'NL',
      '/lang/ua' => 'UA',
];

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

      if ($href === '/' && $p === '/') {
            return true;
      }

      if ($href !== '/' && str_starts_with($p, $href)) {
            return true;
      }

      return false;
}

function initials(?string $nameOrEmail): string
{
      $s = trim((string) $nameOrEmail);

      if ($s === '') {
            return 'U';
      }

      $parts = preg_split('/\s+/', $s);

      if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
      }

      return strtoupper(substr($s, 0, 1));
}

$displayName = (string) ($authUser['name'] ?? '') ?: (string) ($authUser['email'] ?? '');
$avatarText = initials($displayName);
$roleText = strtoupper((string) $authRole);
?>

<div class="nav">
      <div class="nav__inner">
            <a class="logo-action" href="/">
                  <div class="whole-logo">
                        <div class="logo-background-bulb">
                              <div class="logo-area">
                                    <img class="sword" src="/assets/media/logo.svg" alt="Festival logo">
                              </div>
                        </div>
                        <div class="logo-text">The Festival</div>
                  </div>
            </a>

            <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"
                  aria-controls="primary-navigation">
                  <span class="nav-toggle__icon" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                  </span>
            </button>

            <div class="nav__right" id="primary-navigation">
                  <nav class="menu" aria-label="Primary navigation">
                        <a class="link <?= navActive('/') ? 'is-active' : '' ?>" href="/">Home</a>
                        <a class="link <?= navActive('/agenda') ? 'is-active' : '' ?>" href="/agenda">Agenda</a>

                        <div class="dropdown">
                              <button class="dropdown__btn" type="button">
                                    Events <span class="dropdown__caret" aria-hidden="true">▾</span>
                              </button>

                              <div class="dropdown-content" aria-label="Events">
                                    <?php foreach ($menuItem as $link => $label): ?>
                                    <a class="dropdown__item"
                                          href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
                                          <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <?php endforeach; ?>
                              </div>
                        </div>

                        <div class="dropdown">
                              <button class="dropdown__btn" type="button">
                                    <img class="dropdown-icon" src="/assets/media/language-icon.svg"
                                          alt="Language icon">
                                    <?= htmlspecialchars($currentLang ?? 'ENG', ENT_QUOTES, 'UTF-8') ?>
                                    <span class="dropdown__caret" aria-hidden="true">▾</span>
                              </button>

                              <div class="dropdown-content" aria-label="Language">
                                    <?php foreach ($language as $link => $label): ?>
                                    <a class="dropdown__item"
                                          href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
                                          <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <?php endforeach; ?>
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
                        <?php endforeach; ?>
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

                            <?php if (!isRole($authRole, UserRole::Employee)): ?>
                            <a class="dropdown__item" href="/program">My Program</a>
                            <?php endif; ?>

                            <?php if (isRole($authRole, UserRole::Admin)): ?>
                            <a class="dropdown__item" href="/users">Manage users</a>
                            <a class="dropdown__item" href="/admin/cms">CMS dashboard</a>
                            <a class="dropdown__item" href="/admin/orders">Manage orders</a>
                            <a class="dropdown__item" href="/admin/tickets/scanner">Scan tickets</a>
                            <a class="dropdown__item" href="/admin/pages">All pages</a>
                            <?php endif; ?>

                            <?php if (isRole($authRole, UserRole::Employee)): ?>
                            <a class="dropdown__item" href="/admin/tickets/scanner">Scan tickets</a>
                            <?php endif; ?>

                            <form method="post" action="/logout" class="logout__form"
                                onsubmit="return confirm('Logout now?');">
                                <button class="dropdown__item" type="submit">Logout</button>
                            </form>
                        </div>
                  </nav>
            </div>
      </div>
</div>