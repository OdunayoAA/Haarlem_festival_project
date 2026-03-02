<?php
$page = $ViewBag['page'];
$sections = $ViewBag['sections'] ?? [];
$event = $ViewBag['event'] ?? null;

$title = $event ? "Edit Jazz Event Page: " . $event['title'] : "Edit Jazz Main Page";
$saveAction = $event ? "/admin/jazz/event/" . (int)$event['id'] : "/admin/jazz";
?>

<h1><?= htmlspecialchars($title) ?></h1>

<!-- SAVE FORM -->
<form method="post" action="<?= htmlspecialchars($saveAction) ?>">
      <input type="hidden" name="page_id" value="<?= (int)$page['id'] ?>">

      <?php foreach ($sections as $s): ?>
      <fieldset style="margin:16px 0; padding:12px; border:1px solid #ccc;">
            <legend>Section #<?= (int)$s['id'] ?></legend>

            <label>Type</label><br>
            <select name="sections[<?= (int)$s['id'] ?>][section_type]">
                  <?php foreach (['hero','about','text_block','video_embed','albums','gallery'] as $t): ?>
                  <option value="<?= $t ?>" <?= (($s['section_type'] ?? '') === $t) ? 'selected' : '' ?>>
                        <?= $t ?>
                  </option>
                  <?php endforeach; ?>
            </select>

            <br><br>

            <label>Title</label><br>
            <input style="width:100%" type="text" name="sections[<?= (int)$s['id'] ?>][title]"
                  value="<?= htmlspecialchars($s['title'] ?? '') ?>">

            <br><br>

            <label>Content</label><br>
            <textarea style="width:100%; height:120px"
                  name="sections[<?= (int)$s['id'] ?>][content]"><?= htmlspecialchars($s['content'] ?? '') ?></textarea>

            <br><br>

            <label>Image URL</label><br>
            <input style="width:100%" type="text" name="sections[<?= (int)$s['id'] ?>][image_url]"
                  value="<?= htmlspecialchars($s['image_url'] ?? '') ?>">
      </fieldset>
      <?php endforeach; ?>

      <button type="submit">Save changes</button>
</form>

<hr>

<!-- ADD SECTION -->
<form method="post" action="/admin/jazz/sections/add" style="margin-bottom:12px;">
      <input type="hidden" name="page_id" value="<?= (int)$page['id'] ?>">
      <label>Add section type:</label>
      <select name="section_type">
            <?php foreach (['text_block','video_embed','albums','gallery','hero','about'] as $t): ?>
            <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach; ?>
      </select>
      <button type="submit">Add section</button>
</form>

<!-- DELETE SECTION (one per section) -->
<?php foreach ($sections as $s): ?>
<form method="post" action="/admin/jazz/sections/delete" style="display:inline;">
      <input type="hidden" name="section_id" value="<?= (int)$s['id'] ?>">
      <button type="submit" onclick="return confirm('Delete section #<?= (int)$s['id'] ?>?')">
            Delete section #<?= (int)$s['id'] ?>
      </button>
</form>
<?php endforeach; ?>

<hr>

<p>
      <a href="/jazz">Go to Jazz main page</a>
      <?php if ($event): ?>
      | <a href="/jazz/<?= htmlspecialchars($event['slug']) ?>">Go to event page</a>
      <?php endif; ?>
</p>