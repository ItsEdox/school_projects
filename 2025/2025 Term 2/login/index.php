<?php

    require "../config/config.php";
    
    session_start();

    if (isset($_SESSION["id"])) {
       header("Location: /"); 
    }

    if (isset($_POST["username"]) && isset($_POST["password"])) {
        $conn = new sql_access();
        if (($ret = $conn->login($_POST["username"], $_POST["password"])) != null) {
            $_SESSION["id"] = $ret[0];
            $_SESSION["user"] = $_POST["username"];
            $_SESSION["admin"] = $ret[1];
            header("Location: /app");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>
        Login
    </h1>
    <form action="." method="post">
        <input type="text" name="username"><br>
        <input type="password" name="password"><br>
        <input type="submit">
    </form>
</body>
</html>