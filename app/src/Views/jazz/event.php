<?php
// app/Views/jazz/event.php
// Hardcoded Jazz Detail Page (NO CMS YET)

$title = 'Jazz - Haarlem Festival';
$css   = '/css/jazz/jazz.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

require __DIR__ . '/../shared/alerts.php';
?>

<main class="jazz">

      <!-- DETAIL HERO -->
      <section class="detail-hero" style="background-image:url('/assets/img/jazz/detail/gare-hero.jpg');">
            <div class="detail-hero__overlay"></div>

            <div class="container detail-hero__content">
                  <a class="back-link" href="/events/jazz">← Back to main</a>

                  <div class="detail-hero__grid">
                        <div class="detail-hero__left">
                              <h1 class="detail-hero__title">GARE DU NORD</h1>

                              <p class="detail-hero__lead">
                                    Gare du Nord is a sleek, late-night nu-jazz/lounge project that fuses smoky sax,
                                    vintage soul,
                                    down-tempo beats, and cinematic grooves into a sound that feels classy, intimate,
                                    and irresistibly cool.
                              </p>
                        </div>

                        <div class="detail-hero__right">
                              <div class="video-card">
                                    <button class="video-card__play" type="button" aria-label="Play video">▶</button>
                                    <div class="video-card__frame">
                                          <!-- later: iframe or video embed -->
                                    </div>
                              </div>
                        </div>
                  </div>

                  <button class="scroll-down scroll-down--detail" type="button"
                        onclick="document.querySelector('#detail-info').scrollIntoView({behavior:'smooth'})">
                        <span class="scroll-down__icon">⌄</span>
                  </button>
            </div>
      </section>

      <!-- INFO STRIP -->
      <section id="detail-info" class="detail-info">
            <div class="container detail-info__grid">

                  <div class="detail-info__date">
                        <div class="detail-info__dow">SATURDAY</div>
                        <div class="detail-info__day">25 JULY 2026</div>
                  </div>

                  <div class="detail-info__time">
                        <div class="kv">
                              <div class="kv__k">STARTS:</div>
                              <div class="kv__v">18:00</div>
                        </div>
                        <div class="kv">
                              <div class="kv__k">ENDS:</div>
                              <div class="kv__v">19:00</div>
                        </div>
                  </div>

                  <div class="detail-info__money">
                        <div class="kv">
                              <div class="kv__k">PRICE:</div>
                              <div class="kv__v">€15,00</div>
                        </div>
                        <div class="kv">
                              <div class="kv__k">LOCATION:</div>
                              <div class="kv__v">PATRONAAT MAIN HALL</div>
                        </div>
                  </div>

                  <div class="detail-info__cta">
                        <button class="btn btn-primary btn-wide">BUY TICKETS</button>
                  </div>

                  <div class="detail-info__divider"></div>

                  <div class="detail-info__date">
                        <div class="detail-info__dow">SUNDAY</div>
                        <div class="detail-info__day">26 JULY 2026</div>
                  </div>

                  <div class="detail-info__time">
                        <div class="kv">
                              <div class="kv__k">STARTS:</div>
                              <div class="kv__v">20:00</div>
                        </div>
                        <div class="kv">
                              <div class="kv__k">ENDS:</div>
                              <div class="kv__v">21:00</div>
                        </div>
                  </div>

                  <div class="detail-info__money">
                        <div class="kv">
                              <div class="kv__k">PRICE:</div>
                              <div class="kv__v">FREE</div>
                        </div>
                        <div class="kv">
                              <div class="kv__k">LOCATION:</div>
                              <div class="kv__v">GROTE MARKT</div>
                        </div>
                  </div>

                  <div class="detail-info__cta">
                        <button class="btn btn-primary btn-wide">BUY TICKETS</button>
                  </div>

            </div>
      </section>

      <!-- BODY -->
      <section class="detail-body">
            <div class="container detail-body__grid">

                  <div class="detail-body__text">
                        <p>
                              Formed in 2001 as the Dutch-Belgian duo Doc (Ferdi Lancee) and Inca (Barend Fransen),
                              Gare du Nord broke through with (In Search Of) Excellounge — a debut whose warm,
                              lounge-jazz signature
                              helped set the tone for everything that followed.
                        </p>

                        <p>
                              Musically, Gare du Nord lives in the sweet spot between downtempo lounge, funky jazz,
                              and soulful songwriting — where the rhythm section stays smooth and steady, keys add a
                              velvet glow,
                              and sax lines drift through the mix like perfume in the air.
                        </p>

                        <p>
                              Live, Gare du Nord leans into the club band feel: elegant grooves, big dynamic swells,
                              and a strong vocalist presence — the kind of set that’s perfect for leaning back and
                              soaking it in.
                        </p>

                        <div class="lineup">
                              <div class="lineup__title">Line-up:</div>
                              <ul class="lineup__list">
                                    <li>Vocals / Guitar - Aron Raams</li>
                                    <li>Lead Vocals - Leona Philippo</li>
                                    <li>Keys - Ferry Lagendijk</li>
                                    <li>Bass - Sven Happel</li>
                                    <li>Drums - Marc Schenk</li>
                                    <li>Sax / EWI - Miguel Boelens</li>
                              </ul>
                        </div>
                  </div>

                  <div class="detail-body__rule"></div>

                  <div class="detail-albums">
                        <h2 class="detail-section-title">Top albums and eps</h2>

                        <div class="albums-grid">
                              <article class="album">
                                    <img src="/assets/img/jazz/detail/album-1.jpg" alt="Album cover">
                                    <div class="album__info">
                                          <div class="album__name">Sex 'n' jazz</div>
                                          <div class="album__date">4 May 2007</div>
                                          <div class="album__desc">Seductive groove-jazz classic</div>
                                          <button class="btn btn-light btn-sm">LISTEN NOW</button>
                                    </div>
                              </article>

                              <article class="album">
                                    <img src="/assets/img/jazz/detail/album-2.jpg" alt="Album cover">
                                    <div class="album__info">
                                          <div class="album__name">Lilywhite Soul</div>
                                          <div class="album__date">16 September 2011</div>
                                          <div class="album__desc">Velvet lounge-soul shimmer</div>
                                          <button class="btn btn-light btn-sm">LISTEN NOW</button>
                                    </div>
                              </article>
                        </div>
                  </div>

                  <div class="detail-gallery">
                        <h2 class="detail-section-title">Photo gallery</h2>
                        <div class="gallery-row">
                              <img src="/assets/img/jazz/detail/gallery-1.jpg" alt="Gallery image">
                              <img src="/assets/img/jazz/detail/gallery-2.jpg" alt="Gallery image">
                              <img src="/assets/img/jazz/detail/gallery-3.jpg" alt="Gallery image">
                        </div>
                  </div>

            </div>
      </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>