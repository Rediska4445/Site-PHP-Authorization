<?php
	require_once $_SERVER['DOCUMENT_ROOT'] . '/data.php';

	session_start();
	if (!isset($_SESSION[$USER_SESSION_]) || $_SESSION[$USER_SESSION_] !== true) {
		header('Location: /sys/auth.php');
		exit();
	}
	
	if(isset($_SESSION[$ADMIN_SESSION_])) {
		unset($_SESSION[$ADMIN_SESSION_]);
	}

	$chatFile = $_SERVER['DOCUMENT_ROOT'] . '/static/chat_messages.json';
	$messages = [];

	// Загрузка сообщений
	if (file_exists($chatFile)) {
		$json = file_get_contents($chatFile);
		$messages = json_decode($json, true) ?: [];
	}

	// Обработка отправки сообщения
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
		$message = trim($_POST['message']);
		if (!empty($message)) {
			$newMessage = [
				'user' => htmlspecialchars($_SESSION[$USER_SESSION_NAME_], ENT_QUOTES, 'UTF-8'),
				'text' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
				'time' => date('H:i:s'),
				$PERM_ => (int)$_SESSION[$PERM_] // Добавляем привилегию
			];
					
			$messages[] = $newMessage;
			
			file_put_contents($chatFile, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
			
			header('Location: ' . $_SERVER['PHP_SELF']);
			exit();
		}
	}

	$login = htmlspecialchars($_SESSION[$USER_SESSION_NAME_], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>Чат</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .chat-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .chat-header {
            background: #007cba;
            color: white;
            padding: 10px 15px;
            text-align: center;
        }
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            background-color: #e3f2fd;
            word-wrap: break-word;
        }
        .message-header {
            font-size: 0.8em;
            color: #666;
            margin-bottom: 5px;
        }
        .message-body {
            font-size: 1em;
        }
        .chat-form {
            padding: 10px;
            border-top: 1px solid #ddd;
            background: white;
            display: flex;
        }
        .chat-form input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        .chat-form button {
            padding: 10px 15px;
            background: #007cba;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .chat-form button:hover {
            background: #005a87;
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">Чат (<?= $login ?>)</div>
        <div class="chat-messages">
			<?php foreach ($messages as $msg): ?>
				<div class="message">
					<div class="message-header">
						<?= $msg['user'] ?>, <?= $msg['time'] ?> 
						<span style="color: <?= $msg[$PERM_] == 2 ? 'red' : 'green' ?>">[<?= $msg[$PERM_] == 2 ? 'Админ' : 'Пользователь' ?>]</span>
					</div>
					<div class="message-body"><?= $msg['text'] ?></div>
				</div>
			<?php endforeach; ?>
            <?php if (empty($messages)): ?>
                <p>Сообщений пока нет.</p>
            <?php endif; ?>
        </div>
        <form class="chat-form" method="POST">
            <input type="text" name="message" placeholder="Введите сообщение..." maxlength="500" required />
            <button type="submit">Отправить</button>
        </form>
    </div>
</body>
</html>
