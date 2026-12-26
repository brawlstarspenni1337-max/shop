<?php
namespace App\Models;
use App\Core\Database;

class Product {
    public static function getAll($categoryId = null, $minPrice = null, $maxPrice = null, $inStock = false) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if ($categoryId) {
            $sql .= " AND category_id = ?";
            $params[] = $categoryId;
        }
        if ($minPrice !== null && $minPrice !== '') {
            $sql .= " AND price >= ?";
            $params[] = $minPrice;
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $sql .= " AND price <= ?";
            $params[] = $maxPrice;
        }
        if ($inStock) {
            $sql .= " AND stock > 0";
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    public static function getCategories() {
        $db = Database::getInstance();
        return $db->query("SELECT * FROM categories")->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    public static function getById($id) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}
