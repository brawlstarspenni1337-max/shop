<?php
namespace App\Controllers;
use App\Core\Database;
use App\Models\Product;

class AdminController {
    public function index() {
        $db = Database::getInstance();
        $error = '';

        if (($_SESSION['role'] ?? '') !== 'admin') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                $stmt = $db->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
                $stmt->execute([$email]);
                $u = $stmt->fetch(\PDO::FETCH_ASSOC);

                if ($u && password_verify($password, $u['password'])) {
                    $_SESSION['user_id'] = $u['id'];
                    $_SESSION['role'] = 'admin';
                    $_SESSION['last_name'] = $u['last_name'];
                    $_SESSION['first_name'] = $u['first_name'];
                    header("Location: /admin");
                    exit;
                } else {
                    $error = "Неверный вход";
                }
            }

            $orders = [];
            $products = [];
            $categories = [];

            require __DIR__ . '/../Views/layouts/main.php';
            require __DIR__ . '/../Views/admin.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['status'])) {
                $db->prepare("UPDATE orders SET status=? WHERE id=?")
                   ->execute([$_POST['status'], $_POST['order_id']]);
            }
            if (isset($_POST['add_cat'])) {
                $db->prepare("INSERT INTO categories (name, slug) VALUES (?,?)")
                   ->execute([$_POST['name'], $_POST['slug']]);
            }
            if (isset($_POST['add_prod'])) {
                $db->prepare("INSERT INTO products (category_id, name, description, price) VALUES (?,?,?,?)")
                   ->execute([
                       $_POST['category_id'],
                       $_POST['name'],
                       $_POST['description'],
                       $_POST['price']
                   ]);
            }
            header("Location: /admin");
            exit;
        }

        if (isset($_GET['del_cat'])) {
            $db->prepare("DELETE FROM categories WHERE id=?")->execute([$_GET['del_cat']]);
            header("Location: /admin");
            exit;
        }
        if (isset($_GET['del_prod'])) {
            $db->prepare("DELETE FROM products WHERE id=?")->execute([$_GET['del_prod']]);
            header("Location: /admin");
            exit;
        }

        $orders = $db->query("
            SELECT o.*, CONCAT(u.last_name,' ',u.first_name) AS user_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.id DESC
        ")->fetchAll(\PDO::FETCH_ASSOC) ?: [];

        $products = Product::getAll() ?: [];
        $categories = Product::getCategories() ?: [];

        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/admin.php';
    }

    public function updateStatus() {
        header("Location: /admin");
        exit;
    }
}
