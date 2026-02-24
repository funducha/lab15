<?php
session_start();
header("Content-Type: application/json");

// Проверка авторизации для всех действий
if (!isset($_SESSION['user'])) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Доступ запрещен. Требуется авторизация."]);
    exit;
}

$currentUser = $_SESSION['user'];
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

// Валидация входных данных
if ($action === 'add' && (!isset($data['text']) || trim($data['text']) === '')) {
    echo json_encode(["status" => "error", "message" => "Текст задачи не может быть пустым"]);
    exit;
}

// Загрузка задач из файла
$tasks = [];
if (file_exists('tasks.json')) {
    $tasks = json_decode(file_get_contents('tasks.json'), true) ?? [];
}

switch ($action) {
    case 'read':
        // Фильтруем задачи только для текущего пользователя
        $userTasks = array_filter($tasks, function($task) use ($currentUser) {
            return $task['user'] === $currentUser;
        });
        
        // Защита от XSS при отправке данных
        $safeTasks = array_map(function($task) {
            $task['text'] = htmlspecialchars($task['text'], ENT_QUOTES, 'UTF-8');
            return $task;
        }, array_values($userTasks));
        
        echo json_encode([
            "status" => "success",
            "tasks" => $safeTasks
        ]);
        break;
        
    case 'add':
        // Добавление новой задачи с защитой от XSS
        $newTask = [
            "id" => time(),
            "user" => $currentUser,
            "text" => htmlspecialchars($data['text'], ENT_QUOTES, 'UTF-8')
        ];
        $tasks[] = $newTask;
        file_put_contents('tasks.json', json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["status" => "success"]);
        break;
        
    case 'delete':
        $idToDelete = $data['id'];
        $deleted = false;
        
        foreach ($tasks as $key => $task) {
            // Проверка прав - задача должна принадлежать текущему пользователю
            if ($task['id'] == $idToDelete && $task['user'] === $currentUser) {
                unset($tasks[$key]);
                $deleted = true;
                break;
            }
        }
        
        if ($deleted) {
            file_put_contents('tasks.json', json_encode(array_values($tasks), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Задача не найдена или нет прав на удаление"]);
        }
        break;
        
    default:
        echo json_encode(["status" => "error", "message" => "Неизвестное действие"]);
}
?>