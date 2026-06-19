<?php
    // $db_connect = new PDO('mysql:host=localhost; dbname=dobas;', 'root', '', [
    //     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    //     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    // ]);

    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "dobas";

    $db_connect = mysqli_connect($server, $username, $password, $database);

    if (!$db_connect) {
        die("Failed to connect to database ! Check the connection and try again !" . mysqli_connect_error());
    }
?>