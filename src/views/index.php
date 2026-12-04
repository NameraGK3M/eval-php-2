<?php ob_start() ?>

<!-- <h1>Acceuil</h1>

<button onclick="window.open('/deux', '_self')">Suite</button>

<form method="post">
	<?php if (isset($error['oui'])) : ?>
		<p class="style-error"><?= ($error['oui']) ?></p>
	<?php endif ?>
	<label for="oui">Oui :</label>
	<input type="text" id="oui" name="oui">

	<button type="submit">+</button>
</form>

<?php foreach ($nomTable as $oui): ?>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) ($oui['oui'] ? 'O' : 'N')) ?></p>
<?php endforeach; ?> -->

<?php
renderTemplate('layout', [
	'title' => 'Acceuil',
	'css' => 'style',
	'js' => 'js',
	'content' => ob_get_clean(),
]);
?>