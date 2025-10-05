<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Reader</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .login-form {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    width: 320px;
  }
  .login-form h2 {
    margin-bottom: 20px;
    color: #333;
    text-align: center;
  }
  .login-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: bold;
  }
  .login-form input[type="text"],
  .login-form input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 14px;
  }
  .login-form button {
    width: 100%;
    padding: 12px;
    background-color: #4676d7;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
  }
  .login-form button:hover {
    background-color: #355bb5;
  }
</style>
</head>
<body>

<form class="login-form" action="auth.php" method="POST">
  <h2>Вход в систему</h2>

  <label for="login">Логин</label>
  <input type="text" id="login" name="login" placeholder="Введите логин" required />

  <label for="password">Пароль</label>
  <input type="password" id="password" name="pass" placeholder="Введите пароль" required />

  <button type="submit">Войти</button>

  <button type="button" id="reg" style="margin-top: 10px; width: 100%; padding: 12px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">
      Перейти к регистрации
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

            $stmt = $pdo->prepare("SELECT * FROM users WHERE name=:name");
            $stmt->bindValue(":name", $login);
            $stmt->execute();

            $res = $stmt->fetch();

            if ($res) {
                if(password_verify($pass, $res['pass'])) {
                    $perm = $res['permissions'];

                    session_start();

                    if($perm == $user_perm) {
                        $_SESSION[$USER_SESSION_] = true;

                        header("Location: " . $for_users);
                        exit();
                    } else if($perm == $admin_perm) {
                        $_SESSION[$ADMIN_SESSION_] = true;

                        header("Location: " . $for_admins);
                        exit();
                   }

                   echo "<label>Добро пожаловать, $login!</label>";
                } else {
                           echo "<label style=\"margin-top: 10px; text-align: center; padding: 12px; color: red; border: none; border-radius: 4px;\">Неверный пароль!</label>";
                }
            } else {
               echo "<label style=\"margin-top: 10px; text-align: center; padding: 12px; color: red; border: none; border-radius: 4px;\">Такого пользователя не существует!</label>";
            }
        }
    ?>

  <script>
	  document.addEventListener('DOMContentLoaded', function() {
		document.getElementById('reg').addEventListener('click', function() {
		  window.location.href = '/sys/reg.php';
		});
	  });
	</script>
</form>

</body>
</html>