<?php

    require "../config/config.php";

    $conn = new sql_access();
    $hash = password_hash("cooldude123", PASSWORD_DEFAULT);
    $conn->query("
        INSERT INTO users (username, password, admin)
        VALUES ('ewan', '" . $hash . "', true);
    ");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>