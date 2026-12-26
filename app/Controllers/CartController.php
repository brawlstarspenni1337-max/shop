<?php
namespace App\Controllers;
use App\Models\Product;
use App\Core\Database;

class CartController {
    
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
    }

    public function add() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Авторизуйтесь']);
            exit;
        }

        $id = $_POST['id'] ?? null;
        if ($id) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
            echo json_encode(['status' => 'ok', 'count' => array_sum($_SESSION['cart'])]);
        }
        exit;
    }

    public function update() {
        $this->checkAuth();
        $id = $_POST['id'] ?? null;
        $action = $_POST['action'] ?? null;
        
        if ($id && isset($_SESSION['cart'][$id])) {
            if ($action === 'plus') {
                $_SESSION['cart'][$id]++;
            } elseif ($action === 'minus') {
                $_SESSION['cart'][$id]--;
                if ($_SESSION['cart'][$id] <= 0) unset($_SESSION['cart'][$id]);
            }
        }
        header("Location: /cart");
        exit;
    }

    public function remove() {
        $this->checkAuth();
        $id = $_POST['id'] ?? null;
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: /cart");
        exit;
    }

    public function index() {
        $this->checkAuth(); 
        
        $cartItems = [];
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                $product = Product::getById($id);
                if ($product) {
                    $product['qty'] = $qty;
                    $product['sum'] = $product['price'] * $qty;
                    $total += $product['sum'];
                    $cartItems[] = $product;
                }
            }
        }

        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/cart.php';
    }

    // НОВОЕ: страница с формой контактов
    public function checkoutForm() {
        $this->checkAuth();

        $cartItems = [];
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                $product = Product::getById($id);
                if ($product) {
                    $product['qty'] = $qty;
                    $product['sum'] = $product['price'] * $qty;
                    $total += $product['sum'];
                    $cartItems[] = $product;
                }
            }
        }

        if (empty($cartItems)) {
            header("Location: /cart");
            exit;
        }

        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/checkout.php';
    }

    // ИЗМЕНЕНО: сохранение заказа с контактными данными
    public function checkout() {
        $this->checkAuth();

        if (empty($_SESSION['cart'])) {
            header("Location: /cart");
            exit;
        }

        $name  = trim($_POST['contact_name'] ?? '');
        $phone = trim($_POST['contact_phone'] ?? '');
        $addr  = trim($_POST['contact_address'] ?? '');
        if ($name === '' || $phone === '' || $addr === '') {
            header("Location: /checkout");
            exit;
        }

        $db = Database::getInstance();
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $qty) {
            $p = Product::getById($id);
            $total += $p['price'] * $qty;
        }

        $stmt = $db->prepare("INSERT INTO orders (user_id, total_price, status, contact_name, contact_phone, contact_address) VALUES (?, ?, 'Новый', ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total, $name, $phone, $addr]);
        $orderId = $db->lastInsertId();

        foreach ($_SESSION['cart'] as $id => $qty) {
            $p = Product::getById($id);
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_per_item) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $id, $qty, $p['price']]);
        }

        unset($_SESSION['cart']);
        header("Location: /profile");
        exit;
    }
}
