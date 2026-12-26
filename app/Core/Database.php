<?php
namespace App\Core;
use PDO;

class Database {
    private static $instance = null;
    public $pdo;

    private function __construct() {
        $this->pdo = new PDO("mysql:host=localhost;dbname=shop_db;charset=utf8mb4", "root", "root");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function getInstance() {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance->pdo;
    }
}
