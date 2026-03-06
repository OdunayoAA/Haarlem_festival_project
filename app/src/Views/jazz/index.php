<?php
// app/Views/jazz/index.php
// Hardcoded Jazz Main Page (NO CMS YET)

$title = 'Jazz - Haarlem Festival';
$css   = '/css/jazz/jazz.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

require __DIR__ . '/../shared/alerts.php';
?>

<main class="jazz">

      <!-- HERO -->

      <!-- DONE -->
      <section class="hero">
            <div class="hero-bg"></div>
            <div class="hero-overlay"></div>

            <div class="hero-inner">
                  <div class="hero-left">
                        <p class="hero-kicker">WELCOME TO</p>
                        <h1 class="hero-title">HAARLEM JAZZ</h1>
                        <a class="button button-primary" href="#events">SEE THE FESTIVAL'S JAZZ EVENTS</a>
                  </div>

                  <div class="hero-right">
                        <p class="hero-tagline">
                              CELEBRATING JAZZ<br> SINCE 1949
                        </p>
                  </div>
            </div>
            <button class="scroll-down" type="button"
                  onclick="document.querySelector('#about').scrollIntoView({behavior:'smooth'})">
                  <img src="/assets/jazz/arrow_down_jazz.svg" alt="bottom-arrow">
            </button>
      </section>

      <?php require __DIR__ . '/../partials/about.php'; ?>

      <!-- EVENTS NAV -->
      <section id="events" class="jazz-events-section">
            <div class="events-container">
                  <div class="events-nav">
                        <a class="pill pill--active" href="#all">ALL EVENTS</a>
                        <a class="pill" href="#thu">THURSDAY</a>
                        <a class="pill" href="#fri">FRIDAY</a>
                        <a class="pill" href="#sat">SATURDAY</a>
                        <a class="pill" href="#sun">SUNDAY</a>
                  </div>

                  <!-- EVENTS GRID -->
                  <div class="events-grid">
                        <?php
        // Hardcoded cards (later: loop)
        $cards = [
          [
            'title' => 'KARSU',
            'date' => 'FRI 24 JULY',
            'time' => '18:00 - 19:00',
            'price' => '€15.00',
            'img' => '/assets/jazz/karsu.png'
          ],
          [
            'title' => 'EVOLVE',
            'date' => 'FRI 24 JULY',
            'time' => '20:00 - 21:00',
            'price' => '€15.00',
            'img' => '/assets/jazz/evolve.png'
          ],
          [
            'title' => 'GUMBO KINGS',
            'date' => 'SAT 25 JULY',
            'time' => '18:00 - 19:00',
            'price' => 'FREE',
            'img' => '/assets/jazz/gumbo-kings.png'
          ],
          [
            'title' => 'GARE DU NORD',
            'date' => 'SAT 25 JULY',
            'time' => '18:00 - 19:00',
            'price' => '€15.00',
            'img' => '/assets/img/jazz/events/gare.jpg',
            'link' => '/events/jazz/gare-du-nord'
          ],
          [
            'title' => 'WICKED JAZZ SOUNDS',
            'date' => 'SUN 26 JULY',
            'time' => '20:00 - 21:00',
            'price' => 'FREE',
            'img' => '/assets/img/jazz/events/wicked.jpg'
          ],
          [
            'title' => 'ERIC VLOEIMANS & HOTSPOT',
            'date' => 'SUN 26 JULY',
            'time' => '21:00 - 22:00',
            'price' => '€15.00',
            'img' => '/assets/img/jazz/events/eric.jpg'
          ],
        ];

        foreach ($cards as $c):
          $href = $c['link'] ?? '#';
        ?>
                        <article class="jazz-event-card"
                              style="background-image:url('<?= htmlspecialchars($c['img']) ?>')">
                              <div class="jazz-event-card__overlay"></div>

                              <div class="jazz-event-card__body">
                                    <h3 class="jazz-event-card__title"><?= htmlspecialchars($c['title']) ?></h3>

                                    <p class="jazz-event-card__desc">
                                          Powerful vocals and piano-driven songs blending jazz, pop and global
                                          influences.
                                    </p>

                                    <div class="jazz-event-card__bottom">
                                          <div class="jazz-event-card__datebox">
                                                <span
                                                      class="jazz-event-card__date"><?= htmlspecialchars($c['date']) ?></span>
                                                <span
                                                      class="jazz-event-card__time"><?= htmlspecialchars($c['time']) ?></span>
                                          </div>

                                          <a class="jazz-event-card__btn" href="<?= htmlspecialchars($href) ?>">Add to
                                                cart</a>
                                    </div>
                              </div>
                        </article>
                        <?php endforeach; ?>
                  </div>
            </div>
      </section>

      <!-- ALL-ACCESS PASS -->
      <section class="jazz-section jazz-pass">
            <div class="container-about-passes">
                  <div class="pass-header">
                        <img class="pass-header__icon" src="/assets/jazz/microphone.png" alt="Microphone">
                        <div class="pass-header__text">
                              <h2><span>/</span> All-Access pass</h2>
                              <p>
                                    Some nights feel like they're made of rhythm and glow.
                                    With one festival pass, you can drift from stage to stage, from trumpets to tight
                                    grooves, discovering new moods, new voices, and new late-night stories in every
                                    corner of Haarlem.
                                    Tonight, the city is your jazz club.
                                    Explore it in your own
                                    tempo.
                              </p>
                        </div>
                  </div>
            </div>

            <div class="container-all-access-passes">
                  <div class="pass-grid">
                        <article class="pass-card" style="background-image:url('/assets/jazz/second.png')">
                              <div class="pass-card__overlay"></div>

                              <div class="pass-card__ticket"></div>

                              <div class="pass-card__best">Best Value</div>

                              <div class="pass-card__content">
                                    <h3 class="pass-card__title">All-Access pass</h3>
                                    <div class="pass-card__price">€80.00</div>
                                    <a class="pass-card__btn" href="#">BUY A PASS</a>
                                    <div class="pass-card__capacity">** Capacity limits apply. Arrive early for
                                          headliners. **</div>
                              </div>
                        </article>

                        <article class="pass-card" style="background-image:url('/assets/jazz/second.png')">
                              <div class="pass-card__overlay"></div>
                              <div class="pass-card__ticket"></div>

                              <div class="pass-card__content">
                                    <h3 class="pass-card__title">All-Access pass</h3>
                                    <div class="pass-card__price">€35.00</div>
                                    <a class="pass-card__btn" href="#">BUY A PASS</a>
                                    <div class="pass-card__capacity">** Capacity limits apply. Arrive early for
                                          headliners. **</div>
                              </div>
                        </article>

                        <article class="pass-card" style="background-image:url('/assets/jazz/second.png')">
                              <div class="pass-card__overlay"></div>
                              <div class="pass-card__ticket"></div>

                              <div class="pass-card__content">
                                    <h3 class="pass-card__title">All-Access pass</h3>
                                    <div class="pass-card__price">€35.00</div>
                                    <a class="pass-card__btn" href="#">BUY A PASS</a>
                                    <div class="pass-card__capacity">** Capacity limits apply. Arrive early for
                                          headliners. **</div>
                              </div>
                        </article>

                        <article class="pass-card" style="background-image:url('/assets/jazz/second.png')">
                              <div class="pass-card__overlay"></div>
                              <div class="pass-card__ticket"></div>

                              <div class="pass-card__content">
                                    <h3 class="pass-card__title">All-Access pass</h3>
                                    <div class="pass-card__price">€35.00</div>
                                    <a class="pass-card__btn" href="#">BUY A PASS</a>
                                    <div class="pass-card__capacity">** Capacity limits apply. Arrive early for
                                          headliners. **</div>
                              </div>
                        </article>
                  </div>
            </div>
      </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>