<?php
/**
 * @var \App\Models\Database\Content\PageSection $section
 * @var \App\Models\Database\Artist\ArtistAlbum[] $albums
 */

$displayAlbums = is_array($section->displayAlbums) ? $section->displayAlbums : [];
$titleText = trim((string) ($section->titleText ?? 'Top Albums and EPs'));
$emptyText = trim((string) ($section->emptyText ?? 'No albums available yet.'));
?>

<section class="jazz-albums">
      <div class="container">
            <h2><?= htmlspecialchars($titleText) ?></h2>

            <?php if (empty($displayAlbums)): ?>
            <p><?= htmlspecialchars($emptyText) ?></p>
            <?php else: ?>
            <div class="albums-grid">
                  <?php foreach ($displayAlbums as $album): ?>
                  <?php
                        $albumTitle = trim((string) ($album->title ?? ''));
                        $coverImage = trim((string) ($album->coverImage ?? ''));
                        $buttonText = trim((string) ($album->buttonText ?? 'LISTEN NOW'));
                        $releaseDate = trim((string) ($album->releaseDate ?? ''));
                        $description = trim((string) ($album->description ?? ''));
                        $listenUrl = trim((string) ($album->listenUrl ?? ''));
                  ?>

                  <article class="album-card">
                        <?php if ($coverImage !== ''): ?>
                        <img src="<?= htmlspecialchars($coverImage) ?>" alt="<?= htmlspecialchars($albumTitle) ?>">
                        <?php endif; ?>

                        <div class="album-card__content">
                              <h3><?= htmlspecialchars($albumTitle) ?></h3>

                              <?php if (!empty($releaseDate)): ?>
                              <div class="album-card__date">
                                    <?= htmlspecialchars((string) $releaseDate) ?>
                              </div>
                              <?php endif; ?>

                              <p><?= htmlspecialchars((string) $description) ?></p>

                              <?php if (!empty($listenUrl)): ?>
                              <a class="album-card__btn" href="<?= htmlspecialchars($listenUrl) ?>" target="_blank"
                                    rel="noopener">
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
