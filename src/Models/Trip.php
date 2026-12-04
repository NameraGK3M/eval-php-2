<?php

namespace Models;

use Exception;
use PDO;

class Trip extends Database {
    private int $id;
    private string $title;
    private string $desc;
    private int $budget;
    private string $season;
    private int $created_at;

    public function getId() {return $this->id;}
    public function getTitle() {return $this->title;}
    public function getDesc() {return $this->desc;}
    public function getBudget() {return $this->budget;}
    public function getSeason() {return $this->season;}
    public function getCreatedAt() {return $this->created_at;}

    public function setTitle($value) {
        if (empty($value))	throw new Exception('Title is required');
		if (strlen($value) > 150) throw new Exception('Title can"t be uper 150 characters');

		$this->title = htmlspecialchars($value);
    }
    public function setDesc($value) {
        if (empty($value))	throw new Exception('Desc is required');

		$this->desc = htmlspecialchars($value);
    }
    public function setBudget($value) {
        if (empty($value))	throw new Exception('Bugdet is required');
		if (($value) < 0) throw new Exception('Bugdet can"t be down 0€');

		$this->budget = htmlspecialchars($value);
    }
    public function setSeason($value) {
        if (empty($value))	throw new Exception('Season is required');

		$this->season = htmlspecialchars($value);
    }


    public function findAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM `trips`");
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function findById() {
        $queryExecute = $this->db->prepare("SELECT `id` FROM `trips`");
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function create() {
        $queryExecute = $this->db->prepare("INSERT INTO `trips`(`id`, `title`, `description`, `budget`, `season`, `created_at`) VALUES (':title',':description',':budget',':season',':created_at'");
        $queryExecute->bindValue(':id', $this->title, PDO::PARAM_INT);
        $queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->desc, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);
		$queryExecute->bindValue(':created_at', $this->created_at, PDO::PARAM_INT);
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function update() {
        $queryExecute = $this->db->prepare("UPDATE `trips` SET `id`=':id',`title`=':title',`description`=':description',`budget`=':budget',`season`=':season',`created_at`=':created_at' ");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
        $queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->desc, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);
		$queryExecute->bindValue(':created_at', $this->created_at, PDO::PARAM_INT);
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
    public function delete() {
        $queryExecute = $this->db->prepare("DELETE FROM `trips` WHERE `id` = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		if (!$queryExecute->execute()) {
			throw new Exception("Error connection");
		}

        return $data;
    }
}