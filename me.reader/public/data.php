<?php
    $config_file = 'static/data.txt';
	
    if (file_exists($config_file)) {
        $lines = file($config_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) {
                continue;
            }
            
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);
                
                switch ($key) {
                    case 'DB_host':
                        $DB_host = $value;
                        break;
                    case 'DB_dbname':
                        $DB_dbname = $value;
                        break;
                    case 'DB_user':
                        $DB_user = $value;
                        break;
                    case 'DB_pass':
                        $DB_pass = $value;
                        break;
                    case 'DB_charset':
                        $DB_charset = 'utf8mb4';
                        break;
                    case 'ADMIN_SESSION_':
                        $ADMIN_SESSION_ = $value;
                        break;
                    case 'USER_SESSION_':
                        $USER_SESSION_ = $value;
                        break;
                    case 'USER_SESSION_NAME_':
                        $USER_SESSION_NAME_ = $value;
                        break;
                    case 'USER_NAME_':
                        $USER_NAME_ = $value;
                        break;
                    case 'UUID_':
                        $UUID_ = $value;
                        break;
                    case 'for_users':
                        $for_users = $value;
                        break;
                    case 'for_admins':
                        $for_admins = $value;
                        break;
                    case 'admin_perm':
                        $admin_perm = $value;
                        break;
                    case 'user_perm':
                        $user_perm = $value;
                        break;
                }
            }
        }
    } else {
        $DB_host = 'MySQL-8.4';
        $DB_dbname = 'readerDB';
        $DB_user = 'root';
        $DB_pass = '';
        $DB_charset = 'utf8mb4';
        $ADMIN_SESSION_ = 'admin_logged_in';
        $USER_SESSION_ = 'user_logged_in';
        $USER_SESSION_NAME_ = 'user_name_logged_in';
        $UUID_ = 'uuid';
		$PERM_ = 'perm';
        $for_users = '/sys/super-security/for-users.php';
        $for_admins = '/sys/super-security/for-admins.php';
        $admin_perm = '2';
        $user_perm = '1';
    }
?>