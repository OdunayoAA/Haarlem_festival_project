<?php
$albums = $data['albums'] ?? [];
?>
<!--
<section class="jazz-albums">
      <div class="container">
            <h2><?= htmlspecialchars($section->title ?? 'Top Albums and EPs') ?></h2>

            <?php if (empty($albums)): ?>
            <p>No albums available yet.</p>
            <?php else: ?>
            <div class="albums-grid">
                  <?php foreach ($albums as $album): ?>
                  <article class="album-card">
                        <img src="/assets/img/jazz/albums/<?= htmlspecialchars($album['cover_image'] ?? 'placeholder.jpg') ?>"
                              alt="<?= htmlspecialchars($album['title'] ?? '') ?>">
                        <h3><?= htmlspecialchars($album['title'] ?? '') ?></h3>
                        <p><?= htmlspecialchars($album['description'] ?? '') ?></p>
                  </article>
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>
-->

<section class="jazz-albums">
      <div class="container">
            <h2><?= htmlspecialchars($section->title ?? 'Top Albums and EPs') ?></h2>

            <?php if (empty($albums)): ?>
            <p>No albums available yet.</p>
            <?php else: ?>
            <div class="albums-grid">
                  <?php foreach ($albums as $album): ?>
                  <article class="album-card">
                        <img src="/assets/jazz/albums/<?= htmlspecialchars($album['cover_image'] ?? 'placeholder.jpg') ?>"
                              alt="<?= htmlspecialchars($album['title'] ?? '') ?>">

                        <div class="album-card__content">
                              <h3><?= htmlspecialchars($album['title'] ?? '') ?></h3>

                              <?php if (!empty($album['release_date'])): ?>
                              <div class="album-card__date">
                                    <?= htmlspecialchars((string)$album['release_date']) ?>
                              </div>
                              <?php endif; ?>

                              <p><?= htmlspecialchars($album['description'] ?? '') ?></p>

                              <?php if (!empty($album['listen_url'])): ?>
                              <a class="album-card__btn" href="<?= htmlspecialchars($album['listen_url']) ?>"
                                    target="_blank" rel="noopener">
                                    LISTEN NOW
                              </a>
                              <?php endif; ?>
                        </div>
                  </article>
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>