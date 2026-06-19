<?php
    function isUserConnected() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            $_SESSION['message']['failure'] = "Vous n'avez pas accès à cette page !";
            header("location:http://localhost/dobas.cg/login.php");
            exit();
        }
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
                    header("location:http://localhost/dobas.cg/user/");
                    exit();
                } else {
                    setcookie("remember-me", "", -1);
                }
            } else {
                setcookie("remember-me", "", -1);
            }
        }
    }

?>