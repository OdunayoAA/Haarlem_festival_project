<?php

/** @var \App\ViewModels\HomeViewModel $model */

$title = $model->title;
$css   = $model->css;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

$actions = $model->primaryActions;
$img     = $model->img;
?>
<div class="content">
      <main class="container py-4 flex-grow-1" id="mainContent" tabindex="-1" aria-labelledby="pageTitle">

            <?php require __DIR__ . '/../shared/alerts.php'; ?>

            <!-- HERO -->
            <header class="hero-bg rounded-4 p-3 p-md-4 mb-4 soft-card" aria-describedby="pageIntro">
                  <div class="hero-content">
                        <div class="row align-items-center g-4">
                              <div class="col-12 col-lg-7">

                                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill border bg-white mb-2"
                                          role="note" aria-label="Festival highlights">
                                          <span class="badge text-bg-primary">Festival</span>
                                          <span class="small text-secondary">Music • Food • Art • Community</span>
                                    </div>

                                    <h1 class="h2 fw-bold mb-2" id="pageTitle">Haarlem Festival</h1>
                                    <p class="text-secondary mb-3" id="pageIntro" style="max-width: 60ch;">
                                          Explore the festival experience and manage your account in one place.
                                    </p>

                                    <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Primary actions">
                                          <?php foreach ($actions as $a): ?>
                                          <a class="<?= htmlspecialchars($a['class']) ?>"
                                                href="<?= htmlspecialchars($a['href']) ?>">
                                                <?= htmlspecialchars($a['label']) ?>
                                          </a>
                                          <?php endforeach; ?>
                                    </div>

                                    <!-- Tips -->
                                    <div class="row g-2 mt-3" aria-label="Festival tips">
                                          <div class="col-12 col-md-6">
                                                <div class="p-3 border rounded-4 bg-white h-100">
                                                      <div class="fw-semibold mb-1">Arrive prepared</div>
                                                      <div class="text-secondary small">Comfortable shoes • Power bank •
                                                            Light
                                                            rain jacket.
                                                      </div>
                                                </div>
                                          </div>

                                          <div class="col-12 col-md-6">
                                                <div class="p-3 border rounded-4 bg-white h-100">
                                                      <div class="fw-semibold mb-1">Plan your day</div>
                                                      <div class="text-secondary small">Pick highlights early • Leave
                                                            time
                                                            between venues •
                                                            Use the map.</div>
                                                </div>
                                          </div>

                                          <div class="col-12 col-md-6">
                                                <div class="p-3 border rounded-4 bg-white h-100">
                                                      <div class="fw-semibold mb-1">Stay hydrated</div>
                                                      <div class="text-secondary small">Drink water • Take short breaks
                                                            • Eat
                                                            regularly.</div>
                                                </div>
                                          </div>

                                          <div class="col-12 col-md-6">
                                                <div class="p-3 border rounded-4 bg-white h-100">
                                                      <div class="fw-semibold mb-1">Enjoy responsibly</div>
                                                      <div class="text-secondary small">Respect the city • Keep it clean
                                                            •
                                                            Look out for each
                                                            other.</div>
                                                </div>
                                          </div>
                                    </div>

                              </div>

                              <div class="col-12 col-lg-5">
                                    <div class="rounded-4 overflow-hidden border bg-white">
                                          <img class="img-fluid w-100" style="object-fit:cover; max-height: 300px;"
                                                src="<?= htmlspecialchars($img['hero'] ?? '/assets/media/festival_hero.jpg') ?>"
                                                alt="Festival crowd in Haarlem" loading="eager" decoding="async">
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mt-2" aria-label="Key highlights">
                                          <span class="chip"><span aria-hidden="true">🎶</span> Live music</span>
                                          <span class="chip"><span aria-hidden="true">🍔</span> Food & drinks</span>
                                          <span class="chip"><span aria-hidden="true">🎨</span> Art & culture</span>
                                    </div>
                              </div>

                        </div>
                  </div>
            </header>

            <!-- HIGHLIGHTS GRID -->
            <section class="mb-4" aria-labelledby="highlightsTitle">
                  <div class="d-flex flex-wrap gap-2 align-items-end mb-3">
                        <div>
                              <h2 class="h4 mb-1" id="highlightsTitle">Festival highlights</h2>
                              <p class="text-secondary mb-0">A quick look at what you can experience during Haarlem
                                    Festival.
                              </p>
                        </div>
                  </div>

                  <div class="row g-3">
                        <div class="col-12 col-md-6 col-lg-3">
                              <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <img class="w-100" style="height:180px; object-fit:cover;"
                                          src="<?= htmlspecialchars($img['svc1'] ?? '/assets/media/festival_music.jpg') ?>"
                                          alt="Live music performance" loading="lazy" decoding="async">
                                    <div class="card-body">
                                          <h3 class="h5 mb-1">Live performances</h3>
                                          <p class="text-secondary mb-0">Discover stages, artists, and sets across the
                                                city.
                                          </p>
                                    </div>
                              </article>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                              <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <img class="w-100" style="height:180px; object-fit:cover;"
                                          src="<?= htmlspecialchars($img['svc2'] ?? '/assets/media/festival_food.jpg') ?>"
                                          alt="Food stalls at the festival" loading="lazy" decoding="async">
                                    <div class="card-body">
                                          <h3 class="h5 mb-1">Food & drinks</h3>
                                          <p class="text-secondary mb-0">Local bites, street food, and cozy spots to
                                                recharge.
                                          </p>
                                    </div>
                              </article>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                              <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <img class="w-100" style="height:180px; object-fit:cover;"
                                          src="<?= htmlspecialchars($img['svc3'] ?? '/assets/media/festival_art.jpg') ?>"
                                          alt="Art activity at the festival" loading="lazy" decoding="async">
                                    <div class="card-body">
                                          <h3 class="h5 mb-1">Art & culture</h3>
                                          <p class="text-secondary mb-0">Installations, exhibitions, and pop-up
                                                experiences.
                                          </p>
                                    </div>
                              </article>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                              <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    <img class="w-100" style="height:180px; object-fit:cover;"
                                          src="<?= htmlspecialchars($img['svc4'] ?? '/assets/media/festival_family.jpg') ?>"
                                          alt="Family activities at the festival" loading="lazy" decoding="async">
                                    <div class="card-body">
                                          <h3 class="h5 mb-1">Family activities</h3>
                                          <p class="text-secondary mb-0">Workshops and spaces made for all ages.</p>
                                    </div>
                              </article>
                        </div>
                  </div>
            </section>

            <!-- TWO FEATURE CARDS -->
            <section class="row g-3 mb-4" aria-labelledby="featureTitle">
                  <div class="col-12 col-lg-6">
                        <article class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                              <div class="row g-0 h-100">
                                    <div class="col-12 col-md-5">
                                          <img class="w-100 h-100" style="object-fit:cover;"
                                                src="<?= htmlspecialchars($img['kids'] ?? '/assets/media/festival_kids.jpg') ?>"
                                                alt="Kids workshop during the festival" loading="lazy" decoding="async">
                                    </div>
                                    <div class="col-12 col-md-7">
                                          <div class="card-body">
                                                <h2 class="h5 mb-2" id="featureTitle">Family-friendly moments</h2>
                                                <p class="text-secondary mb-3">
                                                      Activities, calm areas, and creative workshops so everyone can
                                                      enjoy the
                                                      festival.
                                                </p>
                                                <ul class="text-secondary mb-0">
                                                      <li>Creative workshops</li>
                                                      <li>Safe family areas</li>
                                                      <li>Accessible venues</li>
                                                </ul>
                                          </div>
                                    </div>
                              </div>
                        </article>
                  </div>

                  <div class="col-12 col-lg-6">
                        <article class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                              <div class="row g-0 h-100">
                                    <div class="col-12 col-md-5">
                                          <img class="w-100 h-100" style="object-fit:cover;"
                                                src="<?= htmlspecialchars($img['team'] ?? '/assets/media/festival_team.jpg') ?>"
                                                alt="Festival team and volunteers" loading="lazy" decoding="async">
                                    </div>
                                    <div class="col-12 col-md-7">
                                          <div class="card-body">
                                                <h2 class="h5 mb-2">Your festival account</h2>
                                                <p class="text-secondary mb-3">
                                                      Keep your access secure, update your email, and manage your
                                                      profile
                                                      anytime.
                                                </p>
                                                <div class="d-flex flex-wrap gap-2">
                                                      <span class="badge text-bg-light border">Email verification</span>
                                                      <span class="badge text-bg-light border">Password reset</span>
                                                      <span class="badge text-bg-light border">Profile access</span>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </article>
                  </div>
            </section>

            <!-- DETAILS -->
            <section class="mb-4" aria-labelledby="detailsTitle">
                  <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="row g-0">
                              <div class="col-12 col-lg-5">
                                    <img class="w-100" style="object-fit:cover; max-height:220px; height:220px;"
                                          src="<?= htmlspecialchars($img['detail'] ?? '/assets/media/festival_city.jpg') ?>"
                                          alt="Haarlem city during festival season" loading="lazy" decoding="async">
                              </div>

                              <div class="col-12 col-lg-7">
                                    <div class="card-body p-4">
                                          <h2 class="h4 mb-2" id="detailsTitle">Plan your festival day</h2>
                                          <p class="text-secondary mb-3" style="max-width: 70ch;">
                                                Arrive early, move easily between venues, and enjoy Haarlem at its best.
                                          </p>

                                          <div class="d-flex flex-wrap gap-2">
                                                <span class="badge text-bg-light border">Arrive early</span>
                                                <span class="badge text-bg-light border">Use public transport</span>
                                                <span class="badge text-bg-light border">Stay with friends</span>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </section>

            <!-- TESTIMONIAL -->
            <section class="row g-3 mb-4" aria-labelledby="testimonialTitle">
                  <div class="col-12 col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                              <div class="card-body p-4">

                                    <h2 class="h4 mb-2" id="testimonialTitle">What visitors say</h2>

                                    <figure class="mb-3">
                                          <blockquote class="mb-2" style="font-size:1.02rem;">
                                                “Great vibe, easy access, and the city felt alive all weekend.”
                                          </blockquote>
                                          <figcaption class="text-secondary small">
                                                — Visitor feedback
                                          </figcaption>
                                    </figure>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                          <span class="badge text-bg-success">Easy access</span>
                                          <span class="badge text-bg-primary">Great atmosphere</span>
                                          <span class="badge text-bg-secondary">Friendly crowd</span>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                          <?php foreach ($model->ctaActions as $a): ?>
                                          <a class="<?= htmlspecialchars($a['class']) ?>"
                                                href="<?= htmlspecialchars($a['href']) ?>">
                                                <?= htmlspecialchars($a['label']) ?>
                                          </a>
                                          <?php endforeach; ?>
                                    </div>

                              </div>
                        </div>
                  </div>

                  <div class="col-12 col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                              <img class="w-100" style="object-fit:cover; height: 260px;"
                                    src="<?= htmlspecialchars($img['testimony'] ?? '/assets/media/festival_crowd.jpg') ?>"
                                    alt="Festival crowd enjoying the event" loading="lazy" decoding="async">
                        </div>
                  </div>
            </section>

      </main>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>