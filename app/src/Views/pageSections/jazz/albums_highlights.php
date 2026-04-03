<?php
/** @var \App\Models\PageSection $section */
/** @var \App\Models\ArtistAlbum[] $albums */

$payload = json_decode($section->content ?? '{}', true) ?: [];

$normalizeImagePath = static function (string $path): string {
      $trimmed = trim($path);

      if ($trimmed === '') {
            return '';
      }

      if (
            str_starts_with($trimmed, '/')
            || str_starts_with($trimmed, 'http://')
            || str_starts_with($trimmed, 'https://')
            || str_starts_with($trimmed, '//')
            || str_starts_with($trimmed, 'data:')
      ) {
            return $trimmed;
      }

      return '/uploads/' . ltrim($trimmed, '/');
};

$structuredAlbums = [];

for ($index = 1; $index <= 3; $index++) {
      $title = trim((string) ($payload['album_' . $index . '_title'] ?? ''));
      $releaseDate = trim((string) ($payload['album_' . $index . '_release_date'] ?? ''));
      $description = trim((string) ($payload['album_' . $index . '_description'] ?? ''));
      $listenUrl = trim((string) ($payload['album_' . $index . '_listen_url'] ?? ''));
      $buttonText = trim((string) ($payload['album_' . $index . '_button_text'] ?? ''));
      $coverImage = $normalizeImagePath((string) ($payload['album_' . $index . '_cover_image'] ?? ''));

      if ($title === '' && $releaseDate === '' && $description === '' && $listenUrl === '' && $buttonText === '' && $coverImage === '') {
            continue;
      }

      $structuredAlbums[] = (object) [
            'title' => $title,
            'releaseDate' => $releaseDate,
            'description' => $description,
            'listenUrl' => $listenUrl,
            'buttonText' => $buttonText,
            'coverImage' => $coverImage,
      ];
}

$albums = $structuredAlbums !== [] ? $structuredAlbums : ($section->albums ?? []);
$titleText = $section->title ?? 'Top Albums and EPs';
$emptyText = trim((string) ($payload['body'] ?? $section->content ?? 'No albums available yet.'));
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
                        $coverImage = $album->coverImage ?? '';
                    $buttonText = $album->buttonText ?? 'LISTEN NOW';
                    ?>
                  <article class="album-card">
                                                      <img src="<?= htmlspecialchars($coverImage) ?>"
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