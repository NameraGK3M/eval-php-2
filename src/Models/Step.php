<?php

namespace Models;

use Exception;
use PDO;

class Step extends Database {
    private int $id;
    private int $trip_id;
    private string $destination;
    private string $duration;

    public function getId() {return $this->id;}
    public function getTripId() {return $this->trip_id;}
    public function getDesti() {return $this->destination;}
    public function getDuration() {return $this->duration;}

    public function setTripId($value) {
        if (empty($value))	throw new Exception('Trip"s id is required');

		$this->trip_id = htmlspecialchars($value);
    }
    public function setDesti($value) {
        if (empty($value))	throw new Exception('Destination is required');
        if (strlen($value) > 120) throw new Exception('Destination can"t be uper 120 characters');

		$this->destination = htmlspecialchars($value);
    }
    public function setDuration($value) {
        if (empty($value))	throw new Exception('Duration is required');
		if (strlen($value) > 50) throw new Exception('Duration can"t be down 50min');

		$this->duration = htmlspecialchars($value);
    }

    public function findAllByTripId() {
        $queryExecute = $this->db->prepare("SELECT `trip_id` FROM `trips`");
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function create() {
        $queryExecute = $this->db->prepare("INSERT INTO `steps`(`id`, `trip_id`, `destination`, `duration`) VALUES (':id',':trip_id',':destination',':duration'");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->bindValue(':trip_id', $this->trip_id, PDO::PARAM_INT);
		$queryExecute->bindValue(':destination', $this->destination, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration', $this->duration, PDO::PARAM_STR);
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if ($queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function deleteByTripId() {
        $queryExecute = $this->db->prepare("DELETE `trip_id` FROM `steps` WHERE `id` = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if ($queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
}