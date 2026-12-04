<?php ob_start() ?>

<h1><?= htmlspecialchars((string) $oui['title']) ?> (wouah)</h1>

<button onclick="windows.open('/form', '_self')">add/mofif</button>
<button onclick="windows.open('/list', '_self')">Retour</button>

<?php
renderTemplate('layout', [
	'title' => 'Detail',
	'css' => 'style',
	'js' => 'js',
	'content' => ob_get_clean(),
]);
?>