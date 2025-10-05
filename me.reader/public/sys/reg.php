<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Регистрация</title>
    <style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .register-form {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    width: 320px;
  }
  .register-form h2 {
    margin-bottom: 20px;
    color: #333;
    text-align: center;
  }
  .register-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: bold;
  }
  .register-form input[type="text"],
  .register-form input[type="email"],
  .register-form input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 14px;
  }
  .register-form button {
    width: 100%;
    padding: 12px;
    background-color: #4676d7;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
  }
  .register-form button:hover {
    background-color: #355bb5;
  }
</style>
</head>
<body>

<form class="register-form" action="reg.php" method="POST">
    <h2>Регистрация</h2>

    <label for="username">Логин</label>
    <input type="text" id="login" name="login" placeholder="Введите логин" required />

    <label for="password">Пароль</label>
    <input type="password" id="pass" name="pass" placeholder="Введите пароль" required />

    <label for="passwordConfirm">Повторите пароль</label>
    <input type="password" id="passwordConfirm" name="passwordConfirm" placeholder="Повторите пароль" required />

    <button type="submit">
		Зарегистрироваться
	</button>

    <button type="button" id = "auth"
		style="margin-top: 10px; width: 100%; padding: 12px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">
        Перейти к входу
    </button>

    <?php
        require_once $_SERVER['DOCUMENT_ROOT'] . '/index.php';

        $login = isset($_POST['login']) ? trim($_POST['login']) : '';
        $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';

        if ($login !== '' && $pass !== '') {
            $DB_host = 'MySQL-8.4';
            $DB_dbname = 'readerDB';
            $DB_user = 'root';
            $DB_pass = '';
            $DB_charset = 'utf8mb4';

            $DB_dsn = "mysql:host=$DB_host;dbname=$DB_dbname;charset=$DB_charset";

            $DB_options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $pdo = new PDO($DB_dsn, $DB_user, $DB_pass, $DB_options);

            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, pass, permissions) VALUES (:name, :pass, 1);");
            $stmt->bindValue(":name", $login);
            $stmt->bindValue(":pass", $hash);
            $stmt->execute();

            $res = $stmt->fetch(PDO::FETCH_ASSOC);

            echo "<label style=\"margin-top: 10px; text-align: center; padding: 12px; color: green; border: none; border-radius: 4px;\">Вы зарегистрированы!</label>";
        }
    ?>

	<script>
	  document.addEventListener('DOMContentLoaded', function() {
		document.getElementById('auth').addEventListener('click', function() {
		  window.location.href = '/sys/auth.php';
		});
	  });
	</script>
</form>


</body>
</html>
