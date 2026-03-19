<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\ArtistAlbum[] $albums */

$albums = $section->albums ?? [];
$titleText = $section->title ?? 'Top Albums and EPs';
$emptyText = $section->content ?? 'No albums available yet.';
?>

<section class="jazz-albums">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <?php if (empty($albums)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="albums-grid">
                  <?php foreach ($albums as $album): ?>
                  <?php
                    $coverImage = $album->coverImage ?? 'placeholder.jpg';
                    $buttonText = $album->buttonText ?? 'LISTEN NOW';
                    ?>
                  <article class="album-card">
                        <img src="/assets/jazz/albums/<?= htmlspecialchars($coverImage) ?>"
                              alt="<?= htmlspecialchars($album->title) ?>">

                        <div class="album-card__content">
                              <h3><?= htmlspecialchars($album->title) ?></h3>

                              <?php if (!empty($album->releaseDate)): ?>
                              <div class="album-card__date">
                                    <?= htmlspecialchars((string) $album->releaseDate) ?>
                              </div>
                              <?php endif; ?>

                              <p><?= htmlspecialchars($album->description ?? '') ?></p>

                              <?php if (!empty($album->listenUrl)): ?>
                              <a class="album-card__btn" href="<?= htmlspecialchars($album->listenUrl) ?>"
                                    target="_blank" rel="noopener">
                                    <?= htmlspecialchars($buttonText) ?>
                              </a>
                              <?php endif; ?>
                        </div>
                  </article>
                  <?php endforeach; ?>
            </div>
            <?php endif; ?>
      </div>
</section>