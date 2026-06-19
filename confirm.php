<?php
    require ('@db-connect.php');
    session_start();

    $userId = $_GET['id'];
    $confirmationToken = $_GET['token'];

    $query = "select * from users where userId = ?";
    $data = $db_connect -> query($query);
    $data -> execute([$userId]);
    $user = $data -> fetch();

    
    date_default_timezone_set("Africa/Brazzaville");
    $confirmationDateAndTime = date("d/m/y G:i");

    if ($user && $token == $user -> confirmationToken) {
        $query = "update users set confirmationToken = null and confirmationDateAndTime = $confirmationDateAndTime where userId = $userId";
        $data = $db_connect -> prepare($query);
        $data -> execute([$userId]);
        $_SESSION['message']['success'] = "Votre compte a été confirmé avec success !";
        $_SESSION['user'] = $user;
        header("location:http:/localhost/user.dobas.cg/");
    } else {
        $_SESSION['message']['failure'] = "Ce compte n'existe pas !";
        header("location:signup.php");
    }
    
?>