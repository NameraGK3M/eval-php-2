<?php

$error = [];

use Models\Trip;

$tripModel = new Trip();
$trips = $tripModel->findAll();

renderView('trips/list', [
    'trips' => $trips,
	'error' => $error,
]);