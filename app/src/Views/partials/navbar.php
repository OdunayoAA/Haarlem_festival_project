<?php
require __DIR__ . '/../../../src/helpers.php';

$menuItem = [
    "/yummy" => "YUMMY",
    "/food" => "HISTORY",
    "/jazz" => "JAZZ",
    "/dance" => "DANCE",
    "/stories" => "STORY"
];
$language = [
      "/lang/en" => "ENG",
      "/lang/nl" => "NL",
      "/lang/ua" => "UA"
];

?>
<div class="nav">
      <div class="nav__inner">

            <a class="logo-action" href="/">
                  <div class="whole-logo">
                        <div class="logo-background-bulb">
                              <div class="logo-area">
                                    <img class="sword" src="/assets/media/logo.svg">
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

                              <!-- Menu items dropdown -->
                              <div class="dropdown-content" aria-label="Events">
                                    <?php foreach ($menuItem as $link => $label): ?>
                                    <a class="dropdown__item" href="<?= $link ?>"><?= $label ?></a>
                                    <?php endforeach; ?>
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
                                    <?php foreach($language as $link => $label): ?>
                                    <a class="dropdown__item" href="<?= $link ?>"><?= $label ?></a>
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
                                          <?php if (isRole($authRole, 'admin')): ?>
                                          <a class="dropdown__item" role="menuitem" href="/users">Manage users</a>
                                          <a class="dropdown__item" href="/admin/homepage">Edit homepage</a>
                                          <?php endif; ?>
                                          <form method="post" action="/logout" class="logout__form"
                                                onsubmit="return confirm('Logout now?');">
                                                <button class="dropdown__item" type="submit">Logout</button>
                                          </form>
                                    </div>
                              </div>

                              <?php else: ?>
                              <a class="link link--quiet <?= navActive('/login') ? 'is-active' : '' ?>"
                                    href="/login">Log
                                    in</a>
                              <a class="link link--quiet <?= navActive('/register') ? 'is-active' : '' ?>"
                                    href="/register">Sign up</a>
                              <?php endif; ?>
                        </div>
                  </nav>
            </div>
      </div>
</div>