<?php
require_once 'header.php';

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$currentUser = $_SESSION['user'];
?>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <p>Добро пожаловать, <strong><?php echo htmlspecialchars($currentUser); ?></strong>!</p>
        <a href="logout.php" style="background-color: #f44336; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px;">Выйти</a>
    </div>

    <h2>Добавить новую задачу (AJAX)</h2>
    <input type="text" id="taskInput" placeholder="Введите задачу..." style="width: 70%; padding: 5px;">
    <button id="addTaskBtn">Добавить</button>

    <h2>Мои задачи</h2>
    <div id="tasksList"></div>

    <script>
    // Загрузка задач при загрузке страницы
    loadTasks();
    
    function loadTasks() {
        fetch('api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({action: 'read'})
        })
        .then(response => response.json())
        .then(data => {
            renderTasks(data.tasks);
        });
    }
    
    function renderTasks(tasks) {
        let container = document.getElementById('tasksList');
        
        if (tasks.length === 0) {
            container.innerHTML = '<p>У вас пока нет задач.</p>';
            return;
        }
        
        let html = '';
        tasks.forEach(task => {
            html += `
                <div class="task-item" style="display: flex; justify-content: space-between; align-items: center;">
                    <span>${task.text}</span>
                    <button onclick="deleteTask(${task.id})" style="background-color: #f44336; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Удалить</button>
                </div>
            `;
        });
        container.innerHTML = html;
    }
    
    // Добавление задачи
    document.getElementById('addTaskBtn').addEventListener('click', function() {
        let text = document.getElementById('taskInput').value;
        if (!text.trim()) {
            alert('Введите текст задачи');
            return;
        }
        
        fetch('api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'add',
                text: text
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('taskInput').value = '';
                loadTasks(); // Перезагружаем список без перезагрузки страницы
            }
        });
    });
    
    // Удаление задачи
    function deleteTask(id) {
        if (!confirm('Удалить задачу?')) return;
        
        fetch('api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                action: 'delete',
                id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                loadTasks(); // Перезагружаем список без перезагрузки страницы
            }
        });
    }
    </script>

<?php require_once 'footer.php'; ?>