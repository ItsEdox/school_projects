<?php

    session_start();
    if (!isset($_SESSION["id"])) {
        header("Location: /app");
    }
    if (isset($_POST)) {
        $_SESSION = null;
        session_destroy();       
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Alert!</title>
</head>
<body>
    <h1>Logout?</h1>
    <form action="." method="post">
        <input type="submit">
    </form>
</body>
</html>