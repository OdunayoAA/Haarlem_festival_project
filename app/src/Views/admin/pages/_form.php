<div class="mb-3">
      <label for="event_type_id" class="form-label">Event Type</label>
      <select class="form-select <?= isset($errors['event_type_id']) ? 'is-invalid' : '' ?>" id="event_type_id"
            name="event_type_id">
            <option value="">-- Select event type --</option>
            <?php foreach ($eventTypes as $eventType): ?>
            <option value="<?= (int) $eventType['id'] ?>"
                  <?= (string)($inputs['event_type_id'] ?? '') === (string)$eventType['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($eventType['name']) ?>
            </option>
            <?php endforeach; ?>
      </select>
      <?php if (isset($errors['event_type_id'])): ?>
      <div class="invalid-feedback"><?= htmlspecialchars($errors['event_type_id']) ?></div>
      <?php endif; ?>
</div>

<div class="mb-3">
      <label for="event_id" class="form-label">Linked Event</label>
      <select class="form-select <?= isset($errors['event_id']) ? 'is-invalid' : '' ?>" id="event_id" name="event_id">
            <option value="">-- No linked event --</option>
            <?php foreach ($events as $event): ?>
            <option value="<?= (int) $event['id'] ?>"
                  <?= (string)($inputs['event_id'] ?? '') === (string)$event['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($event['event_type'] . ' — ' . $event['title']) ?>
            </option>
            <?php endforeach; ?>
      </select>
      <?php if (isset($errors['event_id'])): ?>
      <div class="invalid-feedback"><?= htmlspecialchars($errors['event_id']) ?></div>
      <?php endif; ?>
</div>

<div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title"
            value="<?= htmlspecialchars((string) ($inputs['title'] ?? '')) ?>">
      <?php if (isset($errors['title'])): ?>
      <div class="invalid-feedback"><?= htmlspecialchars($errors['title']) ?></div>
      <?php endif; ?>
</div>

<div class="mb-3">
      <label for="slug" class="form-label">Slug</label>
      <input type="text" class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" id="slug" name="slug"
            value="<?= htmlspecialchars((string) ($inputs['slug'] ?? '')) ?>">
      <?php if (isset($errors['slug'])): ?>
      <div class="invalid-feedback"><?= htmlspecialchars($errors['slug']) ?></div>
      <?php endif; ?>
</div>

<?php if (isset($errors['form'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($errors['form']) ?></div>
<?php endif; ?>