<?php
require_once 'header.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($email !== '' && $password !== '') {
        // Загрузка пользователей из файла
        $users = [];
        if (file_exists('users.json')) {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
        }
        
        // Поиск пользователя по email
        $foundUser = null;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $foundUser = $user;
                break;
            }
        }
        
        // Проверка пароля с использованием password_verify
        if ($foundUser && password_verify($password, $foundUser['password'])) {
            $_SESSION['user'] = $foundUser['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Неверный email или пароль";
        }
    } else {
        $error = "Заполните все поля";
    }
}
?>

    <h2>Вход в систему</h2>
    
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-group">
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Пароль:</label><br>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit">Войти</button>
    </form>
    
    <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>

<?php require_once 'footer.php'; ?>