<?php
    function isAdminConnected () {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['admin'])) {
            $_SESSION['message']['failure'] = "Vous ne pouvez pas accéder à cette page !";
            header("location:http://localhost/dobas.cg/[_@dm!n_]/");
            exit();
        }
    }

    function isAdminSuperAdmin () {
        if (isset($_SESSION['admin'])) {
            $adminRole = "";
            $adminRole = $_SESSION['admin'] -> adminRole;
            var_dump($adminRole);
            if ($adminRole == 'Super Admin') {
                $_SESSION['message']['failure'] = "Vous ne pouvez pas accéder à cette page !";
                header("location:http://localhost/dobas.cg/[_@dm!n_]/actions.php");
                exit();
            }
        }
    }

    //  || $adminRole != 'Directeur'

    function isAdminNotSuperAdmin () {
        if (isset($_SESSION['admin'])) {
            $adminRole = "";
            $adminRole = $_SESSION['admin'] -> adminRole;
            var_dump($adminRole);
            if ($adminRole != 'Super Admin') {
                $_SESSION['message']['failure'] = "Vous ne pouvez pas accéder à cette page !";
                header("location:http://localhost/dobas.cg/[_@dm!n_]/actions.php");
                exit();
            }
        }
    }

    function isAdminDirector () {
        if (isset($_SESSION['admin'])) {
            $adminRole = "";
            $adminRole = $_SESSION['admin'] -> adminRole;
            var_dump($adminRole);
            if ($adminRole == 'Directeur') {
                $_SESSION['message']['failure'] = "Vous ne pouvez pas accéder à cette page !";
                header("location:" . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }
    
    function isAdminDefault () {
        if (isset($_SESSION['admin'])) {
            $adminRole = "";
            $adminRole = $_SESSION['admin'] -> adminRole;
            var_dump($adminRole);
            if ($adminRole == 'default') {
                $_SESSION['message']['failure'] = "Vous ne pouvez pas accéder à cette page !";
                header("location:" . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }
?>