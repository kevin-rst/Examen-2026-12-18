<?php

namespace app\models;
USE PDO;

class Model {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
}