<?php
    require_once $_SERVER['DOCUMENT_ROOT'] . '/data.php';

    session_start();
    if (!isset($_SESSION[$ADMIN_SESSION_]) || $_SESSION[$ADMIN_SESSION_] !== true) {
        header('Location: /sys/auth.php');
        exit();
    }

    $login = htmlspecialchars($_SESSION[$USER_SESSION_NAME_], ENT_QUOTES, 'UTF-8');
    $current_uuid = $_SESSION[$UUID_]; // Получаем UUID текущего пользователя из сессии

    $DB_dsn = "mysql:host=$DB_host;dbname=$DB_dbname;charset=$DB_charset";

    $DB_options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($DB_dsn, $DB_user, $DB_pass, $DB_options);
    } catch (PDOException $e) {
        die('Ошибка подключения к базе данных');
    }

    // Обработка создания/редактирования пользователя
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $name = trim($_POST['name']);
        $pass = trim($_POST['pass']);
        $permissions = (int)$_POST['permissions'];

        if ($name && $pass) {
            if ($_POST['action'] === 'create') {
                $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, pass, permissions) VALUES (?, ?, ?)");
                $stmt->execute([$name, $hashed_pass, $permissions]);
            } elseif ($_POST['action'] === 'edit') {
                $id = (int)$_POST['uuid'];
                if ($pass) {
                    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, pass = ?, permissions = ? WHERE uuid = ?");
                    $stmt->execute([$name, $hashed_pass, $permissions, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, permissions = ? WHERE uuid = ?");
                    $stmt->execute([$name, $permissions, $id]);
                }
            }
        }
    }

    // Обработка удаления пользователя
    if (isset($_GET['delete'])) {
        $id = (int)$_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE uuid = ?");
        $stmt->execute([$id]);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }

    // Получение списка пользователей
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE name LIKE ? ORDER BY name");
        $stmt->execute(["%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM users ORDER BY name");
    }
    $users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Админ-панель</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .form-section, .users-section {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            background-color: #4676d7;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        button:hover {
            background-color: #355bb5;
        }
        button.delete {
            background-color: #dc3545;
        }
        button.delete:hover {
            background-color: #c82333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .current-admin {
            background-color: #e3f2fd !important;
            font-weight: bold;
        }
        .search-form {
            display: flex;
            margin-bottom: 15px;
        }
        .search-form input {
            flex-grow: 1;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h2>Управление пользователями</h2>
            <form id="userForm" method="POST">
                <input type="hidden" name="action" value="create" />
                <input type="hidden" name="id" id="userId" value="" />
                <div class="form-group">
                    <label for="name">Имя пользователя</label>
                    <input type="text" id="name" name="name" required />
                </div>
                <div class="form-group">
                    <label for="pass">Пароль</label>
                    <input type="password" id="pass" name="pass" />
                </div>
                <div class="form-group">
                    <label for="permissions">Права доступа</label>
                    <select id="permissions" name="permissions" required>
                        <option value="<?= $user_perm ?>">Пользователь</option>
                        <option value="<?= $admin_perm ?>">Администратор</option>
                    </select>
                </div>
                <button type="submit">Создать</button>
                <button type="button" id="cancelEdit" style="display: none;">Отмена</button>
            </form>
        </div>

        <div class="users-section">
            <h2>Список пользователей</h2>
            <form class="search-form" method="GET">
                <input type="text" name="search" placeholder="Поиск по имени..." value="<?= htmlspecialchars($search) ?>" />
                <button type="submit">Поиск</button>
                <?php if ($search): ?>
                <a href="<?= $_SERVER['PHP_SELF'] ?>"><button type="button">Сброс</button></a>
                <?php endif; ?>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Права</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr<?= $user['uuid'] == $current_uuid ? ' class="current-admin"' : '' ?>>
                        <td><?= $user['uuid'] ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= $user['permissions'] == $admin_perm ? 'Администратор' : 'Пользователь' ?></td>
                        <td>
                            <button class="edit-btn" data-id="<?= $user['uuid'] ?>" data-name="<?= htmlspecialchars($user['name']) ?>" data-permissions="<?= $user['permissions'] ?>">Редактировать</button>
                            <a href="?delete=<?= $user['uuid'] ?>" onclick="return confirm('Удалить пользователя <?= htmlspecialchars($user['name']) ?>?')"><button type="button" class="delete">Удалить</button></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Редактирование пользователя
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('userId').value = this.dataset.id;
                document.getElementById('name').value = this.dataset.name;
                document.getElementById('permissions').value = this.dataset.permissions;
                document.getElementById('pass').value = '';
                document.querySelector('input[name="action"]').value = 'edit';
                document.querySelector('button[type="submit"]').textContent = 'Обновить';
                document.getElementById('cancelEdit').style.display = 'inline-block';
            });
        });

        // Отмена редактирования
        document.getElementById('cancelEdit').addEventListener('click', function() {
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.querySelector('input[name="action"]').value = 'create';
            document.querySelector('button[type="submit"]').textContent = 'Создать';
            this.style.display = 'none';
        });
    </script>
</body>
</html>
