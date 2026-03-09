<h1>Jazz Events</h1>

<a href="/admin/jazz/create">+ New Event</a>

<?php foreach ($events as $e): ?>
<div>
      <strong><?= htmlspecialchars($e['title']) ?></strong>

      <a href="/admin/jazz/events/<?= $e['id'] ?>/edit">Edit</a>

      <form method="post" action="/admin/jazz/events/<?= $e['id'] ?>/delete">
            <!-- <input type="hidden" name="csrf" value="//csrf_token()"> -->
            <button type="submit">Delete</button>
      </form>
</div>
<?php endforeach; ?>