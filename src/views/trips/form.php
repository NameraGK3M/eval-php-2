<?php ob_start() ?>

<h1><?= htmlspecialchars((string) $oui['title']) ?> (wouah)</h1>

<form method="post">
	<?php if (isset($error['participer'])) : ?>
		<p class="style-error"><?= ($error['participer']) ?></p>
	<?php endif ?>
	<button type="submit">Y participer -></button>
</form>

<button onclick="windows.open('/from', '_self')">Retour</button>

<?php
renderTemplate('layout', [
	'title' => 'Fromulaire',
	'css' => 'style',
	'js' => 'js',
	'content' => ob_get_clean(),
]);
?>