<form method="post" action="<?= htmlspecialchars($action) ?>">

      <!-- <input type="hidden" name="csrf" value="//csrf_token() ?>" -->

      <label>
            Title
            <input type="text" name="title" value="<?= htmlspecialchars($event['title'] ?? '') ?>">
      </label>

      <label>
            Subtitle
            <input type="text" name="subtitle" value="<?= htmlspecialchars($event['subtitle'] ?? '') ?>">
      </label>

      <label>
            Slug
            <input type="text" name="slug" value="<?= htmlspecialchars($event['slug'] ?? '') ?>">
      </label>

      <label>
            Description
            <textarea name="description"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
      </label>

      <label>
            Hero Image
            <input type="text" name="hero_image" value="<?= htmlspecialchars($event['hero_image'] ?? '') ?>">
      </label>

      <label>
            Card Image
            <input type="text" name="card_image" value="<?= htmlspecialchars($event['card_image'] ?? '') ?>">
      </label>

      <label>
            Price From
            <input type="number" step="0.01" name="price_from"
                  value="<?= htmlspecialchars($event['price_from'] ?? '') ?>">
      </label>

      <label>
            Duration (minutes)
            <input type="number" name="duration_minutes"
                  value="<?= htmlspecialchars($event['duration_minutes'] ?? '') ?>">
      </label>

      <button type="submit"><?= $submitLabel ?></button>

</form>