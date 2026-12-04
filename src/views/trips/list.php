<?php ob_start()?>

<h1>Liste des voyaes : (wouah)</h1>

<?php foreach ($trips as $trip): ?>
	<p><?= htmlspecialchars((string) $trip['id']) ?></p>
	<button onclick="windows.open('/trips/detail', '_self')">Details</button>
	<p><?= htmlspecialchars((string) $trip['title']) ?></p>
	<button onclick="windows.open('/trips/detail', '_self')">Details</button>
	<p><?= htmlspecialchars((string) $trip['description']) ?></p>
	<button onclick="windows.open('/trips/detail', '_self')">Details</button>
	<p><?= htmlspecialchars((string) $trip['budget']) ?></p>
	<button onclick="windows.open('/trips/detail', '_self')">Details</button>
	<p><?= htmlspecialchars((string) $trip['season']) ?></p>
	<button onclick="windows.open('/trips/detail', '_self')">Details</button>
	<p><?= htmlspecialchars((string) $trip['created_at']) ?></p>
    <button onclick="windows.open('/trips/detail', '_self')">Details</button>
<?php endforeach; ?>

<?php
renderTemplate('layout', [
	'title' => 'Liste',
	'css' => 'style',
	'js' => 'js',
	'content' => ob_get_clean(),
]);
?>