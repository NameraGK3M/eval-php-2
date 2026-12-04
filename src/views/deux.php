<?php ob_start() ?>

<h1>Oui</h1>

<button onclick="window.open('/index', '_self')">Retour</button>

<?php
renderTemplate('layout', [
	'title' => 'deux',
	'css' => 'style',
	'js' => 'js',
	'content' => ob_get_clean(),
]);
?>