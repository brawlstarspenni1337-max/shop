<?php
namespace App\Controllers;
use App\Core\Database;

class AuthController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance();
            $login = trim($_POST['login']); // Получаем либо почту, либо телефон
            
            // Ищем по Email ИЛИ по Телефону
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
            $stmt->execute([$login, $login]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($user && password_verify($_POST['password'], $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['first_name'] = $user['first_name'];
                header("Location: /");
                exit;
            } else {
                $error = "Неверный логин или пароль";
            }
        }
        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($_POST['password'] !== $_POST['confirm_password']) {
                $error = "Пароли не совпадают";
            } else {
                $db = Database::getInstance();
                $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                
                // Если телефон пустой (только +7), сохраняем NULL
                $phone = trim($_POST['phone']);
                if ($phone === '+7' || $phone === '+7 ' || empty($phone)) {
                    $phone = null;
                }

                try {
                    $stmt = $db->prepare("INSERT INTO users (last_name, first_name, middle_name, email, password, phone) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['last_name'], 
                        $_POST['first_name'], 
                        $_POST['middle_name'], 
                        $_POST['email'], 
                        $hash, 
                        $phone
                    ]);
                    header("Location: /login");
                    exit;
                } catch (\Exception $e) {
                    $error = "Этот email уже занят";
                }
            }
        }
        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/register.php';
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/layouts/main.php';
        require __DIR__ . '/../Views/profile.php';
    }

    public function logout() {
        session_destroy();
        header("Location: /");
        exit;
    }
}
