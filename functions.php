<?php
    function generateToken ($length) {
        $alphaNum = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        return substr(str_shuffle(str_repeat($alphaNum, $length)), 0, $length);
    }

    function autoConnect() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_COOKIE['remember-me']) && !isset($_SESSION['user'])) {
            require_once('@db-connect.php');
            if (!isset($db_connect)) {
                global $db_connect;
            }
            $rememberToken = $_COOKIE['remember-me'];
            $parts = explode("::", $rememberToken);
            $userId = $parts[0];
            $query = "select * from users where userId = ?";
            $data = $db_connect -> prepare($query);
            $data -> execute([$userId]);
            $user = $data -> fetch();

            if ($user) {
                $expected = $userId . "::" . $user->rememberToken . sha1($user->userId . "DOBAS");
                if ($expected == $_COOKIE['remember-me']) {
                    $_SESSION['user'] = $user;
                    setcookie("remember-me", $rememberToken, time() + 60 * 60 * 24 * 2);
                    header("location:http://localhost/user.dobas.cg/");
                    exit();
                } else {
                    setcookie("remember-me", "", -1);
                }
            } else {
                setcookie("remember-me", "", -1);
            }
        }
    }

    function mysqliConnect() {
        $server = "localhost";
        $username = "root";
        $password = "";
        $database = "dobas";

        $db_connect = mysqli_connect($server, $username, $password, $database);

        if (!$db_connect) {
            die("Failed to connect to database ! Check the connection and try again !" . mysqli_connect_error());
        }
    }

    function PDOConnect() {
        $db_connect = new PDO('mysql:host=localhost; dbname=dobas;', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ]);}
?>