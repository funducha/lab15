<?php
require_once 'header.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    // Валидация данных
    if ($name === '') {
        $errors[] = "Имя не может быть пустым";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Пароль должен быть не менее 6 символов";
    }
    
    if ($password !== $confirm) {
        $errors[] = "Пароли не совпадают";
    }
    
    if (empty($errors)) {
        // Загрузка существующих пользователей
        $users = [];
        if (file_exists('users.json')) {
            $users = json_decode(file_get_contents('users.json'), true) ?? [];
        }
        
        // Проверка уникальности email
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $errors[] = "Пользователь с таким email уже существует";
                break;
            }
        }
        
        if (empty($errors)) {
            // Хеширование пароля
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $newUser = [
                "id" => time(),
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];
            
            $users[] = $newUser;
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            
            $_SESSION['user'] = $name;
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>

    <h2>Регистрация</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-group">
            <label>Имя:</label><br>
            <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Пароль (минимум 6 символов):</label><br>
            <input type="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label>Подтверждение пароля:</label><br>
            <input type="password" name="confirm_password" required>
        </div>
        
        <button type="submit">Зарегистрироваться</button>
    </form>
    
    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>

<?php require_once 'footer.php'; ?>